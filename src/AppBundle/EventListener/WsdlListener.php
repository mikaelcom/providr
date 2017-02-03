<?php

namespace AppBundle\EventListener;

use AppBundle\File\WsdlContainerAwareFile;
use AppBundle\Event\DeleteWsdlEvent;
use AppBundle\Event\UpdateWsdlContentEvent;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\WsdlPackage;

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
     * @param UpdateWsdlContentEvent $event
     */
    public function onUpdateWsdl(UpdateWsdlContentEvent $event)
    {
        /**
         * Create new version and its associated package to be generated
         */
        /**
         * @var WsdlVersion $previousVersion
         */
        $previousVersion = $event->wsdl->getLastVersion();
        /**
         * @var WsdlVersion $version
         */
        $version = null;
        /**
         * @var WsdlPackage $package
         */
        $package = null;
        if ($previousVersion instanceof WsdlVersion) {
            $package = $previousVersion->getLastPackage();
            $version = clone $previousVersion;
            if ($package instanceof WsdlPackage) {
                $package = clone $package;
            } else {
                $package = $version->hydrateWsdlPackage();
            }
        } else {
            $version = $event->wsdl->hydrateWsdlVersion();
            $package = $version->hydrateWsdlPackage();
        }
        $em = $this->getDoctrine()->getManager();
        $em->persist($version);
        $package->setWsdlVersion($version);
        $em->persist($package);
        $em->flush();
        /**
         * Send notification email
         */
        $this->getUserEmailer()->sendUpdateWsdlContentEmail($package);
    }
    /**
     * @return WsdlContainerAwareFile
     */
    protected function getFile()
    {
        return parent::getFile();
    }
}
