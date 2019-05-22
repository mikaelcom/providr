<?php

namespace App\Event;

use DateTime;
use Symfony\Component\EventDispatcher\Event;
use App\Entity\WsdlPackage;
use App\File\WsdlPackageFile;

class PackageGenerationEndsEvent extends Event
{
    const NAME = 'package.generation.ends';
    /**
     * @var WsdlPackage
     */
    public $package;
    /**
     * @var WsdlPackageFile
     */
    public $packageFile;
    /**
     * @var DateTime
     */
    public $at;
    /**
     * @var float
     */
    public $duration;

    /**
     * @param WsdlPackage     $package
     * @param WsdlPackageFile $packageFile
     * @param DateTime        $at
     * @param float           $duration
     */
    public function __construct(WsdlPackage $package, WsdlPackageFile $packageFile, DateTime $at, $duration)
    {
        $this->package = $package;
        $this->packageFile = $packageFile;
        $this->at = $at;
        $this->duration = $duration;
    }
}
