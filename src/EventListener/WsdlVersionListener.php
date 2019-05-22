<?php

namespace App\EventListener;

use App\File\WsdlVersionContainerAwareFile;
use App\Event\DeleteVersionEvent;

class WsdlVersionListener extends AbstractListener
{
    public function onDeleteVersion(DeleteVersionEvent $event)
    {
        $this->getFile()->deleteVersion($event->getVersion());
        $this->getVersionRepository()->deleteById($event->getVersion()->getId());
    }
}
