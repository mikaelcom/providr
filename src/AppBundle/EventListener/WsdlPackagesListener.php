<?php
namespace AppBundle\EventListener;

use AppBundle\Event\PackagesBeingGeneratedEvent;
use Doctrine\Bundle\DoctrineBundle\Registry;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Event\PackageGenerationStartsEvent;
use AppBundle\Event\PackageGenerationEndsEvent;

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
    public function onPackageGenerationStarts(PackageGenerationStartsEvent $event)
    {
        $this->registry->getRepository('AppBundle:WsdlPackage')->updatePackageGenerationStartedAt($event->package, $event->at);
    }
    public function onPackageGenerationEnds(PackageGenerationEndsEvent $event)
    {
        $this->registry->getRepository('AppBundle:WsdlPackage')->updatePackageGenerationEndedAt($event->package, $event->at, $event->duration);
    }
}
