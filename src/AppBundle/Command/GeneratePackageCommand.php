<?php
namespace AppBundle\Command;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use AppBundle\Event\PackagesBeingGeneratedEvent;
use AppBundle\Exception\NotAnArrayOfWsdlPackageException;
use AppBundle\Entity\WsdlPackage;
use AppBundle\File\WsdlFile;
use AppBundle\Entity\Wsdl;
use Symfony\Component\Filesystem\Exception\IOException;
use AppBundle\Exception\EmptyWsdlContentException;
use AppBundle\Exception\EmptyWsdlFromUriException;
use AppBundle\Exception\UnableToExtractWsdlArchiveException;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use AppBundle\File\WsdlPackageFile;
use AppBundle\Entity\WsdlVersion;
use AppBundle\File\WsdlVersionFile;
use AppBundle\Exception\UndefinedPropertyException;
use WsdlToPhp\PackageGenerator\Generator\Generator;
use AppBundle\Event\PackageGenerationStartsEvent;
use AppBundle\Event\PackageGenerationEndsEvent;

class GeneratePackageCommand extends AbstractCommand
{
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:generate:package')->setDescription('Generate providr\'s packages');
    }
    /**
     * @see \Sdc\AppBundle\Command\Command::execute()
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        parent::execute($input, $output);
        $output->writeln(__METHOD__);
        try {
            $packages = $this->getWsdlPackageRepository()->findWaitingPackages();
            $this->writeln(sprintf('Found %d packages', count($packages)));
            /**
             * Dispatch event about packages being generated,
             * this will mark them as being generated so no other process will process them
             */
            $this->dispatchEvent(PackagesBeingGeneratedEvent::NAME, new PackagesBeingGeneratedEvent($packages));
            /**
             * Generate the package
             */
            foreach ($packages as $package) {
                /**
                 * Dispatch event about packages being generated,
                 * this will mark them as being generated so no other process will process them
                 */
                $startsAt = microtime(true);
                $this->dispatchEvent(PackageGenerationStartsEvent::NAME, new PackageGenerationStartsEvent($package, new \DateTime()));
                $this->generatePackage($package);
                /**
                 * No exception, dispatch event about package that has been generated
                 */
                $this->dispatchEvent(PackageGenerationEndsEvent::NAME, new PackageGenerationEndsEvent($package, new \DateTime(), microtime(true) - $startsAt));
            }
        } catch (NotAnArrayOfWsdlPackageException $e) {
            $this->writeln('Not an array of WsdlPackages');
        } catch (\Exception $e) {
            $this->writeln($e->getMessage());
        } catch (IOException $e) {
            $this->writeln($e->getMessage());
        } catch (EmptyWsdlContentException $e) {
            $this->writeln($e->getMessage());
        } catch (EmptyWsdlFromUriException $e) {
            $this->writeln($e->getMessage());
        } catch (UnableToExtractWsdlArchiveException $e) {
            $this->writeln($e->getMessage());
        } catch (\InvalidArgumentException $e) {
            $this->writeln($e->getMessage());
        } catch (UndefinedPropertyException $e) {
            $this->writeln($e->getMessage());
        }
    }
    protected function generatePackage(WsdlPackage $package)
    {
        $this->writeln(sprintf("\tAbout to generate package #%d named %s", $package->getId(), $package->getName()));
        $version = $package->getWsdlVersion();
        $wsdl = $version->getWsdl();
        $wsdlUri = $wsdl->getUri();
        $wsdlFile = $this->getWsdlFile($wsdl);
        $wsdlVersionFile = $this->getWsdlVersionFile($version, $wsdlFile);
        $wsdlPackageFile = $this->getWsdlPackageFile($package, $wsdlVersionFile);
        /**
         * Need to create the WSDL file physically
         */
        if (! $wsdlFile->wsdlExists()) {
            $wsdlFile->createWsdl();
        }
        /**
         * Need to create the WSDL version file physically
         */
        if (! $wsdlVersionFile->wsdlExists()) {
            $wsdlPath = $wsdlVersionFile->createWsdl();
        } elseif (! empty($wsdlUri)) {
            $wsdlPath = $wsdlUri;
        } else {
            $wsdlPath = $wsdlVersionFile->getWsdlPath();
        }
        /**
         * Load the options
         */
        $options = GeneratorOptions::instance();
        foreach ($package->getOptions() as $name => $value) {
            $options->setOptionValue($name, $value);
        }
        $options->setOrigin($wsdlPath)
            ->setDestination($wsdlPackageFile->getPackageDir())
            ->setStandalone(true)
            ->setComposerName(sprintf('providr-packages/package-%d', $package->getId()));
        /**
         * Load the generator
         */
        $generator = new Generator($options);
        $generator->generatePackage();
        $this->writeln(sprintf("\tFinished to generate package #%d named %s", $package->getId(), $package->getName()));
    }
    /**
     * @return WsdlFile
     */
    protected function getWsdlFile(Wsdl $wsdl)
    {
        return $this->get('providr.basic_wsdl_file')->setWsdl($wsdl);
    }
    /**
     * @return WsdlVersionFile
     */
    protected function getWsdlVersionFile(WsdlVersion $wsdlVersion, WsdlFile $wsdlFile)
    {
        return $this->get('providr.basic_wsdl_version_file')
            ->setWsdl($wsdlVersion)
            ->setWsdlFile($wsdlFile);
    }
    /**
     * @return WsdlPackageFile
     */
    protected function getWsdlPackageFile(WsdlPackage $wsdlPackage, WsdlVersionFile $versionFile)
    {
        return $this->get('providr.basic_wsdl_package_file')
            ->setPackage($wsdlPackage)
            ->setWsdlVersionFile($versionFile);
    }
}
