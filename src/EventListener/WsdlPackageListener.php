<?php

namespace App\EventListener;

use App\Event\DeletePackageEvent;

class WsdlPackageListener extends AbstractListener
{
    /**
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function onDeletePackage(DeletePackageEvent $event)
    {
        $this->getFile()->deletePackage($event->getPackage());
        $this->getPackageRepository()->deleteById($event->getPackage()->getId());
    }
}
