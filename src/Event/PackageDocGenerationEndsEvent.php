<?php

namespace App\Event;

use DateTime;
use Symfony\Component\EventDispatcher\Event;
use App\Entity\WsdlPackage;

class PackageDocGenerationEndsEvent extends Event
{
    const NAME = 'package.doc.generation.ends';
    /**
     * @var WsdlPackage
     */
    public $package;
    /**
     * @var DateTime
     */
    public $at;
    /**
     * @var float
     */
    public $duration;

    /**
     * @param WsdlPackage $package
     * @param DateTime    $at
     * @param float       $duration
     */
    public function __construct(WsdlPackage $package, DateTime $at, $duration)
    {
        $this->package = $package;
        $this->at = $at;
        $this->duration = $duration;
    }
}
