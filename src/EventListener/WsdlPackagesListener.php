<?php

namespace App\EventListener;

use App\Event\PackagesBeingGeneratedEvent;
use App\Event\PackageGenerationStartsEvent;
use App\Event\PackageGenerationEndsEvent;
use App\Event\PackageGenerationFailsEvent;
use App\Event\PackageDocGenerationStartsEvent;
use App\Event\PackageDocGenerationEndsEvent;

class WsdlPackagesListener extends AbstractListener
{
    /**
     * @param PackagesBeingGeneratedEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function onPackagesBeingGenerated(PackagesBeingGeneratedEvent $event)
    {
        $this->getPackageRepository()->markPackagesAsBeingGenerated($event->getPackages());
    }

    /**
     * @param PackageGenerationStartsEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function onPackageGenerationStarts(PackageGenerationStartsEvent $event)
    {
        $this->getPackageRepository()->updatePackageGenerationStartedAt($event->package, $event->at);
    }

    /**
     * @param PackageGenerationEndsEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\Error
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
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
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    public function onPackageGenerationFails(PackageGenerationFailsEvent $event)
    {
        $this->getPackageRepository()->updatePackageGenerationFailed($event->package, $event->at, $event->exception->getMessage());
        $this->getUserEmailer()->sendFailedPackageGenerationEmail($event->package);
    }

    /**
     * @param PackageDocGenerationStartsEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function onPackageDocGenerationStarts(PackageDocGenerationStartsEvent $event)
    {
        $this->getPackageRepository()->updatePackageDocGenerationStartedAt($event->package, $event->at);
    }

    /**
     * @param PackageDocGenerationEndsEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function onPackageDocGenerationEnds(PackageDocGenerationEndsEvent $event)
    {
        $this->getPackageRepository()->updatePackageDocGenerationEndedAt($event->package, $event->at, $event->duration);
    }
}
