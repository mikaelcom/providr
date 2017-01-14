<?php

namespace AppBundle\EventListener;

use AppBundle\File\WsdlVersionContainerAwareFile;
use AppBundle\Event\DeleteVersionEvent;

class WsdlVersionListener extends AbstractListener
{
    /**
     * @param DeleteVersionEvent $event
     */
    public function onDeleteVersion(DeleteVersionEvent $event)
    {
        $this->getFile()->deleteVersion($event->getVersion());
        $this->getVersionRepository()->deleteById($event->getVersion()->getId());
    }
    /**
     * @return WsdlVersionContainerAwareFile
     */
    protected function getFile()
    {
        return parent::getFile();
    }
}
