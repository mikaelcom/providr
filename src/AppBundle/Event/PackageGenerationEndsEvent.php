<?php

namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\Entity\WsdlPackage;
use AppBundle\File\WsdlPackageFile;

class PackageGenerationEndsEvent extends Event
{
    const NAME = 'package.generation.ends';
    /**
     * @var WsdlPackage $package
     */
    public $package;
    /**
     * @var WsdlPackageFile $packageFile
     */
    public $packageFile;
    /**
     * @var \DateTime $at
     */
    public $at;
    /**
     * @var float $duration
     */
    public $duration;
    /**
     * @param WsdlPackage $package
     * @param WsdlPackageFile $packageFile
     * @param \DateTime $at
     * @param float $duration
     */
    public function __construct(WsdlPackage $package, WsdlPackageFile $packageFile, \DateTime $at, $duration)
    {
        $this->package = $package;
        $this->packageFile = $packageFile;
        $this->at = $at;
        $this->duration = $duration;
    }
}
