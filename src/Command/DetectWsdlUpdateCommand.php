<?php

namespace App\Command;

use App\File\WsdlFile;
use App\File\WsdlPackageFile;
use App\File\WsdlVersionFile;
use Doctrine\Common\Persistence\ManagerRegistry;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Command\Command;
use App\Entity\Wsdl;
use App\Event\UpdateWsdlContentEvent;
use App\Entity\WsdlVersion;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class DetectWsdlUpdateCommand extends AbstractCommand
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
        ContainerInterface $container,
        string $name = null
    ) {
        parent::__construct($eventDispatcher, $registry, $env, $name);
        $this->wsdlFile = $wsdlFile;
        $this->wsdlVersionFile = $wsdlVersionFile;
        $this->wsdlPackageFile = $wsdlPackageFile;
    }

    /**
     * {@inheritdoc}
     *
     * @see Command::configure()
     */
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:wsdl:update')->setDescription('Detect WSDL update in order to create a new version and a new package');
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
        $this->updateWsdls();
    }

    protected function updateWsdls()
    {
        $wsdls = $this->getWsdlRepository()->findWsdlsToUpdate();
        foreach ($wsdls as $wsdl) {
            $this->updateWsdl($wsdl);
        }
    }

    protected function updateWsdl(Wsdl $wsdl)
    {
        $this->writeln(sprintf("\tDetecting WSDL update named %s", $wsdl->getName()));
        $uri = $wsdl->getUri();
        if (empty($uri)) {
            return $this->writeln("\t\tEmpty URI, can't do anything!");
        }
        /**
         * Get last version of the WSDL.
         *
         * @var WsdlVersion
         */
        $lastVersion = $wsdl->getLastVersion();
        if ($lastVersion instanceof WsdlVersion) {
            $wsdlFile = $this->wsdlVersionFile->setWsdl($lastVersion)->setWsdlFile($this->wsdlFile->setWsdl($wsdl));
        } else {
            $wsdlFile = $this->wsdlFile->setWsdl($wsdl);
        }
        $localWsdlContent = $wsdlFile->getWsdlContent();
        if (empty($localWsdlContent)) {
            return $this->writeln("\t\tLocal empty content, can't do anything!");
        }
        $currentWsdlContent = $wsdlFile->getWsdlContentFromUri();
        if (empty($currentWsdlContent)) {
            return $this->writeln("\t\tCurrent empty content, can't do anything!");
        }
        if (trim($localWsdlContent) === trim($currentWsdlContent)) {
            return $this->writeln("\t\tSame content, nothing to do!");
        }
        $this->dispatchEvent(UpdateWsdlContentEvent::NAME, new UpdateWsdlContentEvent($wsdl, $currentWsdlContent));

        return $this->writeln("\t\tContent has changed, event fired!");
    }
}
