<?php
namespace AppBundle\EventListener;

use AppBundle\Event\PackagesBeingGeneratedEvent;
use Doctrine\Bundle\DoctrineBundle\Registry;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Event\PackageGenerationStartsEvent;
use AppBundle\Event\PackageGenerationEndsEvent;
use AppBundle\Event\PackageGenerationFailsEvent;
use AppBundle\Repository\WsdlPackageRepository;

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
        $this->getRepository()->markPackagesAsBeingGenerated($event->getPackages());
    }
    public function onPackageGenerationStarts(PackageGenerationStartsEvent $event)
    {
        $this->getRepository()->updatePackageGenerationStartedAt($event->package, $event->at);
    }
    public function onPackageGenerationEnds(PackageGenerationEndsEvent $event)
    {
        $this->getRepository()->updatePackageGenerationEndedAt($event->package, $event->packageFile->getPackageFilesCount(), $event->packageFile->getPackageLinesCount(), $event->packageFile->getPackageFoldersCount(), $event->packageFile->getPackageSize(), $event->at, $event->duration);
    }
    public function onPackageGenerationFails(PackageGenerationFailsEvent $event)
    {
        $this->getRepository()->updatePackageGenerationFailed($event->package, $event->at, $event->exception->getMessage());
    }
    /**
     * @return WsdlPackageRepository
     */
    protected function getRepository()
    {
        return $this->registry->getRepository('AppBundle:WsdlPackage');
    }
}
