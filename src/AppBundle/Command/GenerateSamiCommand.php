<?php

namespace AppBundle\Command;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Event\PackageDocGenerationStartsEvent;
use AppBundle\Event\PackageDocGenerationEndsEvent;

class GenerateSamiCommand extends AbstractCommand
{
    const MODE_ALL = 'all';
    const MODE_PACKAGE = 'package';
    /**
     * {@inheritDoc}
     * @see \Symfony\Component\Console\Command\Command::configure()
     */
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:sami:generate')->setDescription('Generate Sami documentations');
    }
    /**
     * @see Command::execute()
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        parent::execute($input, $output);
        $this->writeln(__METHOD__);
        $packages = $this->getWsdlPackageRepository()->findPackagesWithoutDoc();
        $this->writeln(sprintf('Found %d packages', count($packages)));
        if (count($packages)) {
            foreach ($packages as $package) {
                $this->generatePackageDoc($package);
            }
        }
    }
    /**
     * @param WsdlPackage $package
     */
    protected function generatePackageDoc(WsdlPackage $package)
    {
        $this->writeln(sprintf('About to generate doc for package #%s named %s', $package->getId(), $package->displayName()));
        $this->dispatchEvent(PackageDocGenerationStartsEvent::NAME, new PackageDocGenerationStartsEvent($package, new \DateTime()));
        $startsAt = microtime(true);
        $result = $this->getSami()->generate($this->getWsdlPackageContainerAwareFile($package), $this->output);
        if ((int) $result === 0) {
            $this->dispatchEvent(PackageDocGenerationEndsEvent::NAME, new PackageDocGenerationEndsEvent($package, new \DateTime(), microtime(true) - $startsAt));
        }
    }
}
