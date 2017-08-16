<?php

namespace AppBundle\Command;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Filesystem\Exception\IOException;
use Symfony\Component\Console\Command\Command;
use AppBundle\Event\PackagesBeingGeneratedEvent;
use AppBundle\Event\PackageGenerationStartsEvent;
use AppBundle\Event\PackageGenerationEndsEvent;
use AppBundle\Event\PackageGenerationFailsEvent;
use AppBundle\Exception\NotAnArrayOfWsdlPackageException;
use AppBundle\Exception\EmptyWsdlContentException;
use AppBundle\Exception\EmptyWsdlFromUriException;
use AppBundle\Exception\UnableToExtractWsdlArchiveException;
use AppBundle\Exception\UndefinedPropertyException;
use AppBundle\File\WsdlFile;
use AppBundle\File\WsdlPackageFile;
use AppBundle\File\WsdlVersionFile;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Entity\WsdlVersion;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use WsdlToPhp\PackageGenerator\Generator\Generator;

class GeneratePackageCommand extends AbstractCommand
{
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:generate:package')->setDescription('Generate providr\'s packages');
    }
    /**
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
                    $exception = null;
                    try {
                        $packageFile = $this->generatePackage($package);
                    } catch (IOException $e) {
                        $this->writeln(__METHOD__ . ' at ' . __LINE__ . ': "' . $e->getMessage() . '"');
                        $exception = $e;
                    } catch (EmptyWsdlContentException $e) {
                        $this->writeln(__METHOD__ . ' at ' . __LINE__ . ': "' . $e->getMessage() . '"');
                        $exception = $e;
                    } catch (EmptyWsdlFromUriException $e) {
                        $this->writeln(__METHOD__ . ' at ' . __LINE__ . ': "' . $e->getMessage() . '"');
                        $exception = $e;
                    } catch (UnableToExtractWsdlArchiveException $e) {
                        $this->writeln(__METHOD__ . ' at ' . __LINE__ . ': "' . $e->getMessage() . '"');
                        $exception = $e;
                    } catch (UndefinedPropertyException $e) {
                        $this->writeln(__METHOD__ . ' at ' . __LINE__ . ': "' . $e->getMessage() . '"');
                        $exception = $e;
                    } catch (\InvalidArgumentException $e) {
                        if ($e->getPrevious() instanceof \Exception) {
                            if (stripos($e->getPrevious()->getMessage(), 'SOAP-ERROR') !== false) {
                                $e = $e->getPrevious();
                            }
                        }
                        $this->writeln(__METHOD__ . ' at ' . __LINE__ . ': "' . $e->getMessage() . '"');
                        $exception = $e;
                    } catch (\Exception $e) {
                        $this->writeln(__METHOD__ . ' at ' . __LINE__ . ': "' . $e->getMessage() . '"');
                        $exception = $e;
                    }
                    /**
                     * No exception, dispatch event about package that has been generated
                     */
                    if (empty($exception)) {
                        $this->dispatchEvent(PackageGenerationEndsEvent::NAME, new PackageGenerationEndsEvent($package, $packageFile, new \DateTime(), microtime(true) - $startsAt));
                    } else {
                        $this->dispatchEvent(PackageGenerationFailsEvent::NAME, new PackageGenerationFailsEvent($package, new \DateTime(), $exception));
                    }
                }
            }
        } catch (NotAnArrayOfWsdlPackageException $e) {
            $this->writeln('Not an array of WsdlPackages');
        } catch (\Exception $e) {
            $this->writeln(__METHOD__ . ' at ' . __LINE__ . ': "' . $e->getMessage() . '"');
        }
    }
    /**
     * @param WsdlPackage $package
     * @return WsdlPackageFile
     */
    protected function generatePackage(WsdlPackage $package)
    {
        $this->writeln(sprintf("\tAbout to generate package #%d named %s", $package->getId(), $package->getName()));
        $version = $package->getWsdlVersion();
        $wsdl = $version->getWsdl();
        $wsdlFile = $this->getWsdlFile($wsdl);
        $wsdlVersionFile = $this->getWsdlVersionFile($version, $wsdlFile);
        $wsdlPackageFile = $this->getWsdlPackageFile($package, $wsdlVersionFile);
        /**
         * Need to create the WSDL file physically
         */
        if (!$wsdlFile->wsdlExists()) {
            $wsdlFile->createWsdl();
        }
        /**
         * Need to create the WSDL version file physically
         */
        if (!$wsdlVersionFile->wsdlExists()) {
            $wsdlPath = $wsdlVersionFile->createWsdl();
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
        $options->setOrigin($wsdlPath)->setDestination($wsdlPackageFile->getPackageDir())->setStandalone(true)->setComposerName(sprintf('providr-packages/package-%d', $package->getId()));
        /**
         * Load the generator
         */
        $generator = new Generator($options);
        $generator->generatePackage();
        $this->writeln(sprintf("\tFinished to generate package #%d named %s", $package->getId(), $package->getName()));
        return $wsdlPackageFile;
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
        return $this->get('providr.basic_wsdl_version_file')->setWsdl($wsdlVersion)->setWsdlFile($wsdlFile);
    }
    /**
     * @return WsdlPackageFile
     */
    protected function getWsdlPackageFile(WsdlPackage $wsdlPackage, WsdlVersionFile $versionFile)
    {
        return $this->get('providr.basic_wsdl_package_file')->setPackage($wsdlPackage)->setWsdlVersionFile($versionFile);
    }
}
