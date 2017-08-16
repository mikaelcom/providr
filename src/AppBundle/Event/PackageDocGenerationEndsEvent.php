<?php

namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\Entity\WsdlPackage;

class PackageDocGenerationEndsEvent extends Event
{
    const NAME = 'package.doc.generation.ends';
    /**
     * @var WsdlPackage $package
     */
    public $package;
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
    public function __construct(WsdlPackage $package, \DateTime $at, $duration)
    {
        $this->package = $package;
        $this->at = $at;
        $this->duration = $duration;
    }
}
