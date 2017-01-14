<?php

namespace AppBundle\Command;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use AppBundle\Entity\Wsdl;
use AppBundle\Event\UpdateWsdlContentEvent;
use AppBundle\Entity\WsdlVersion;

class DetectWsdlUpdateCommand extends AbstractCommand
{
    /**
     * {@inheritDoc}
     * @see \Symfony\Component\Console\Command\Command::configure()
     */
    protected function configure()
    {
        parent::configure();
        $this->setName('providr:wsdl:update')->setDescription('Detect WSDL update in order to create a new version and a new package');
    }
    /**
     * @see \Sdc\AppBundle\Command\Command::execute()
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
         * Get last version of the WSDL
         * @var WsdlVersion $lastVersion
         */
        $lastVersion = $wsdl->getLastVersion();
        if (!$lastVersion instanceof WsdlVersion) {
            return $this->writeln("\t\tNo last version, can't do anything!");
        }
        $wsdlVersionFile = $this->getWsdlVersionFile($lastVersion, $this->getWsdlFile($wsdl));
        $localWsdlContent = trim($wsdlVersionFile->getWsdlContent());
        if (empty($localWsdlContent)) {
            return $this->writeln("\t\tEmpty content, can't do anything!");
        }
        $currentWsdlContent = trim($wsdlVersionFile->getWsdlContentFromUri());
        if ($localWsdlContent === $currentWsdlContent) {
            return $this->writeln("\t\tSame content, nothing to do!");
        }
        $this->dispatchEvent(UpdateWsdlContentEvent::NAME, new UpdateWsdlContentEvent($wsdl, $currentWsdlContent));
    }
}
