<?php

namespace App\EventListener;

use App\File\WsdlContainerAwareFile;
use App\Event\DeleteWsdlEvent;
use App\Event\UpdateWsdlContentEvent;
use App\Entity\WsdlVersion;
use App\Entity\WsdlPackage;

class WsdlListener extends AbstractListener
{
    /**
     * @param DeleteWsdlEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function onDeleteWsdl(DeleteWsdlEvent $event)
    {
        $this->getFile()->deleteWsdl($event->getWsdl());
        $this->getWsdlRepository()->deleteById($event->getWsdl()->getId());
    }

    /**
     * @param UpdateWsdlContentEvent $event
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    public function onUpdateWsdl(UpdateWsdlContentEvent $event)
    {
        /**
         * Create new version and its associated package to be generated.
         */
        /**
         * @var WsdlVersion
         */
        $previousVersion = $event->wsdl->getLastVersion();
        /**
         * @var WsdlVersion
         */
        $version = null;
        /**
         * @var WsdlPackage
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
        /*
         * Send notification email
         */
        $this->getUserEmailer()->sendUpdateWsdlContentEmail($package);
    }
}
