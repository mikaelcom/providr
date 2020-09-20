<?php

namespace App\Event;

use App\Entity\WsdlPackage;
use DateTime;
use Symfony\Component\EventDispatcher\Event;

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
     * @param float $duration
     */
    public function __construct(WsdlPackage $package, DateTime $at, $duration)
    {
        $this->package = $package;
        $this->at = $at;
        $this->duration = $duration;
    }
}
