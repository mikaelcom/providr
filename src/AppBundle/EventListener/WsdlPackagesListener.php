<?php

namespace AppBundle\EventListener;

use AppBundle\Event\PackagesBeingGeneratedEvent;
use AppBundle\Event\PackageGenerationStartsEvent;
use AppBundle\Event\PackageGenerationEndsEvent;
use AppBundle\Event\PackageGenerationFailsEvent;
use AppBundle\Event\PackageDocGenerationStartsEvent;
use AppBundle\Event\PackageDocGenerationEndsEvent;

class WsdlPackagesListener extends AbstractListener
{
    /**
     * @param PackagesBeingGeneratedEvent $event
     */
    public function onPackagesBeingGenerated(PackagesBeingGeneratedEvent $event)
    {
        $this->getPackageRepository()->markPackagesAsBeingGenerated($event->getPackages());
    }
    /**
     * @param PackageGenerationStartsEvent $event
     */
    public function onPackageGenerationStarts(PackageGenerationStartsEvent $event)
    {
        $this->getPackageRepository()->updatePackageGenerationStartedAt($event->package, $event->at);
    }
    /**
     * @param PackageGenerationEndsEvent $event
     */
    public function onPackageGenerationEnds(PackageGenerationEndsEvent $event)
    {
        $event->packageFile->fixWsdlPaths();
        $this->getPackageRepository()->updatePackageGenerationEndedAt($event->package, $event->packageFile->getPackageFilesCount(), $event->packageFile->getPackageLinesCount(), $event->packageFile->getPackageFoldersCount(), $event->packageFile->getPackageSize(), $event->at, $event->duration);
        $this->getUserEmailer()->sendGeneratedPackageEmail($event->package);
        if ($this->isProd() && $event->package->isPublic()) {
            $this->getPingomatic()->sendPackage($event->package);
        }
    }
    /**
     * @param PackageGenerationFailsEvent $event
     */
    public function onPackageGenerationFails(PackageGenerationFailsEvent $event)
    {
        $this->getPackageRepository()->updatePackageGenerationFailed($event->package, $event->at, $event->exception->getMessage());
        $this->getUserEmailer()->sendFailedPackageGenerationEmail($event->package);
    }
    /**
     * @param PackageDocGenerationStartsEvent $event
     */
    public function onPackageDocGenerationStarts(PackageDocGenerationStartsEvent $event)
    {
        $this->getPackageRepository()->updatePackageDocGenerationStartedAt($event->package, $event->at);
    }
    /**
     * @param PackageGenerationEndsEvent $event
     */
    public function onPackageDocGenerationEnds(PackageDocGenerationEndsEvent $event)
    {
        $this->getPackageRepository()->updatePackageDocGenerationEndedAt($event->package, $event->at, $event->duration);
    }
}
