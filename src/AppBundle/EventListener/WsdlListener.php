<?php
namespace AppBundle\EventListener;

use AppBundle\File\WsdlContainerAwareFile;
use AppBundle\Event\DeleteWsdlEvent;

class WsdlListener extends AbstractListener
{
    /**
     * @param DeleteWsdlEvent $event
     */
    public function onDeleteWsdl(DeleteWsdlEvent $event)
    {
        $this->getFile()->deleteWsdl($event->getWsdl());
        $this->getWsdlRepository()->deleteById($event->getWsdl()->getId());
    }
    /**
     * @return WsdlContainerAwareFile
     */
    protected function getFile()
    {
        return parent::getFile();
    }
}
