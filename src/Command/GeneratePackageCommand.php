<?php

namespace App\Command;

use DateTime;
use Doctrine\Common\Persistence\ManagerRegistry;
use Exception;
use InvalidArgumentException;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Filesystem\Exception\IOException;
use Symfony\Component\Console\Command\Command;
use App\Event\PackagesBeingGeneratedEvent;
use App\Event\PackageGenerationStartsEvent;
use App\Event\PackageGenerationEndsEvent;
use App\Event\PackageGenerationFailsEvent;
use App\Exception\NotAnArrayOfWsdlPackageException;
use App\Exception\EmptyWsdlContentException;
use App\Exception\EmptyWsdlFromUriException;
use App\Exception\UnableToExtractWsdlArchiveException;
use App\Exception\UndefinedPropertyException;
use App\File\WsdlFile;
use App\File\WsdlPackageFile;
use App\File\WsdlVersionFile;
use App\Entity\WsdlPackage;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use WsdlToPhp\PackageGenerator\Generator\Generator;

class GeneratePackageCommand extends AbstractCommand
{

    protected $wsdlPackageRepository;
    protected $wsdlFile;
    protected $wsdlVersionFile;
    protected $wsdlPackageFile;

    public function __construct(
        EventDispatcherInterface $eventDispatcher,
        ManagerRegistry $registry,
        string $env,
        WsdlFile $wsdlFile,
        WsdlVersionFile $wsdlVersionFile,
        WsdlPackageFile $wsdlPackageFile,
        string $name = null)
    {
        parent::__construct($eventDispatcher, $registry, $env, $name);
        $this->wsdlFile = $wsdlFile;
        $this->wsdlVersionFile = $wsdlVersionFile;
        $this->wsdlPackageFile = $wsdlPackageFile;
    }

    protected function configure()
    {
        parent::configure();
        $this->setName('providr:generate:package')->setDescription('Generate providr\'s packages');
    }

    /**
     * @param InputInterface  $input
     * @param OutputInterface $output
     *
     * @see Command::execute()
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        parent::execute($input, $output);
        $output->writeln(__METHOD__);
        try {
            $packages = $this->getWsdlPackageRepository()->findWaitingPackages();
            $this->writeln(sprintf('Found %d packages', count($packages)));
            if (count($packages)) {
                /*
                 * Dispatch event about packages being generated,
                 * this will mark them as being generated so no other process will process them
                 */
                $this->dispatchEvent(PackagesBeingGeneratedEvent::NAME, new PackagesBeingGeneratedEvent($packages));
                /*
                 * Generate the package
                 */
                foreach ($packages as $package) {
                    /**
                     * Dispatch event about packages being generated,
                     * this will mark them as being generated so no other process will process them.
                     */
                    $startsAt = microtime(true);
                    $this->dispatchEvent(PackageGenerationStartsEvent::NAME, new PackageGenerationStartsEvent($package, new DateTime()));
                    $exception = null;
                    try {
                        $packageFile = $this->generatePackage($package);
                    } catch (IOException $e) {
                        $this->writeln(__METHOD__.' at '.__LINE__.': "'.$e->getMessage().'"');
                        $exception = $e;
                    } catch (EmptyWsdlContentException $e) {
                        $this->writeln(__METHOD__.' at '.__LINE__.': "'.$e->getMessage().'"');
                        $exception = $e;
                    } catch (EmptyWsdlFromUriException $e) {
                        $this->writeln(__METHOD__.' at '.__LINE__.': "'.$e->getMessage().'"');
                        $exception = $e;
                    } catch (UnableToExtractWsdlArchiveException $e) {
                        $this->writeln(__METHOD__.' at '.__LINE__.': "'.$e->getMessage().'"');
                        $exception = $e;
                    } catch (UndefinedPropertyException $e) {
                        $this->writeln(__METHOD__.' at '.__LINE__.': "'.$e->getMessage().'"');
                        $exception = $e;
                    } catch (InvalidArgumentException $e) {
                        if ($e->getPrevious() instanceof Exception) {
                            if (false !== stripos($e->getPrevious()->getMessage(), 'SOAP-ERROR')) {
                                $e = $e->getPrevious();
                            }
                        }
                        $this->writeln(__METHOD__.' at '.__LINE__.': "'.$e->getMessage().'"');
                        $exception = $e;
                    } catch (Exception $e) {
                        $this->writeln(__METHOD__.' at '.__LINE__.': "'.$e->getMessage().'"');
                        $exception = $e;
                    }
                    /*
                     * No exception, dispatch event about package that has been generated
                     */
                    if (empty($exception)) {
                        $this->dispatchEvent(PackageGenerationEndsEvent::NAME, new PackageGenerationEndsEvent($package, $packageFile, new DateTime(), microtime(true) - $startsAt));
                    } else {
                        $this->dispatchEvent(PackageGenerationFailsEvent::NAME, new PackageGenerationFailsEvent($package, new DateTime(), $exception));
                    }
                }
            }
        } catch (NotAnArrayOfWsdlPackageException $e) {
            $this->writeln('Not an array of WsdlPackages');
        } catch (Exception $e) {
            $this->writeln(__METHOD__.' at '.__LINE__.': "'.$e->getMessage().'"');
        }
    }

    /**
     * @param WsdlPackage $package
     *
     * @return WsdlPackageFile
     *
     * @throws EmptyWsdlContentException
     * @throws EmptyWsdlFromUriException
     * @throws UnableToExtractWsdlArchiveException
     * @throws UndefinedPropertyException
     */
    protected function generatePackage(WsdlPackage $package)
    {
        $this->writeln(sprintf("\tAbout to generate package #%d named %s", $package->getId(), $package->getName()));
        $version = $package->getWsdlVersion();
        $wsdl = $version->getWsdl();
        $wsdlFile = $this->wsdlFile->setWsdl($wsdl);
        $wsdlVersionFile = $this->wsdlVersionFile->setWsdl($version)->setWsdlFile($wsdlFile);
        $wsdlPackageFile = $this->wsdlPackageFile->setPackage($package)->setWsdlVersionFile($wsdlVersionFile);
        /*
         * Need to create the WSDL file physically
         */
        if (!$wsdlFile->wsdlExists()) {
            $wsdlFile->createWsdl();
        }
        /*
         * Need to create the WSDL version file physically
         */
        if (!$wsdlVersionFile->wsdlExists()) {
            $wsdlPath = $wsdlVersionFile->createWsdl();
        } else {
            $wsdlPath = $wsdlVersionFile->getWsdlPath();
        }
        /**
         * Load the options.
         */
        $options = GeneratorOptions::instance();
        foreach ($package->getOptions() as $name => $value) {
            $options->setOptionValue($name, $value);
        }
        $options
            ->setOrigin($wsdlPath)
            ->setDestination($wsdlPackageFile->getPackageDir())
            ->setStandalone(true)
            ->setComposerName(sprintf('providr-packages/package-%d', $package->getId()));
        /**
         * Load the generator.
         */
        $generator = new Generator($options);
        $generator->generatePackage();
        $this->writeln(sprintf("\tFinished to generate package #%d named %s", $package->getId(), $package->getName()));

        return $wsdlPackageFile;
    }
}
