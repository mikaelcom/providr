<?php

namespace AppBundle\EventListener;

use AppBundle\File\WsdlPackageContainerAwareFile;
use AppBundle\Event\DeletePackageEvent;

class WsdlPackageListener extends AbstractListener
{
    /**
     * @param DeletePackageEvent $event
     */
    public function onDeletePackage(DeletePackageEvent $event)
    {
        $this->getFile()->deletePackage($event->getPackage());
        $this->getPackageRepository()->deleteById($event->getPackage()->getId());
    }
    /**
     * @return WsdlPackageContainerAwareFile
     */
    protected function getFile()
    {
        return parent::getFile();
    }
}
