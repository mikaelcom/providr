<?php
namespace AppBundle\EventListener;

use AppBundle\Event\PackagesBeingGeneratedEvent;
use Doctrine\Bundle\DoctrineBundle\Registry;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Event\PackageHasBeenGeneratedEvent;

class WsdlPackagesListener
{
    /**
     * @var Registry $registry
     */
    protected $registry;
    /**
     * @param Registry $registry
     */
    public function __construct(Registry $registry)
    {
        $this->registry = $registry;
    }
    public function onPackagesBeingGenerated(PackagesBeingGeneratedEvent $event)
    {
        $this->registry->getRepository('AppBundle:WsdlPackage')->markPackagesAsBeingGenerated($event->getPackages());
    }
    public function onPackageHasBeenGenerated(PackageHasBeenGeneratedEvent $event)
    {
        $this->registry->getRepository('AppBundle:WsdlPackage')->markPackageAsGenerated($event->getPackage());
    }
}
