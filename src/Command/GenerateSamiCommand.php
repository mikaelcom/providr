<?php

namespace App\Command;

use App\File\WsdlPackageContainerAwareFile;
use App\Sami\Service;
use DateTime;
use Doctrine\Common\Persistence\ManagerRegistry;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use App\Entity\WsdlPackage;
use App\Event\PackageDocGenerationStartsEvent;
use App\Event\PackageDocGenerationEndsEvent;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class GenerateSamiCommand extends AbstractCommand
{
    /**
     * @var Service
     */
    protected $sami;

    /**
     * @var WsdlPackageContainerAwareFile
     */
    protected $wsdlPackageContainerAwareFile;

    public function __construct(
        EventDispatcherInterface $eventDispatcher,
        ManagerRegistry $registry,
        string $env,
        Service $sami,
        WsdlPackageContainerAwareFile $wsdlPackageContainerAwareFile,
        $name = null
    ) {
        parent::__construct($eventDispatcher, $registry, $env, $name);
        $this->sami = $sami;
        $this->wsdlPackageContainerAwareFile = $wsdlPackageContainerAwareFile;
    }

    /**
     * {@inheritdoc}
     *
     * @see \Symfony\Component\Console\Command\Command::configure()
     */
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:sami:generate')->setDescription('Generate Sami documentations');
    }

    /**
     * @param InputInterface  $input
     * @param OutputInterface $output
     *
     * @throws \Exception
     *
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
     *
     * @throws \Exception
     */
    protected function generatePackageDoc(WsdlPackage $package)
    {
        $this->writeln(sprintf('About to generate doc for package #%s named %s', $package->getId(), $package->displayName()));
        $this->dispatchEvent(PackageDocGenerationStartsEvent::NAME, new PackageDocGenerationStartsEvent($package, new DateTime()));
        $startsAt = microtime(true);
        $result = $this->sami->generate($this->wsdlPackageContainerAwareFile->setPackage($package), $this->output);
        if (0 === (int) $result) {
            $this->dispatchEvent(PackageDocGenerationEndsEvent::NAME, new PackageDocGenerationEndsEvent($package, new DateTime(), microtime(true) - $startsAt));
        }
    }
}
