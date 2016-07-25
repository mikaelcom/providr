<?php
namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\Entity\WsdlPackage;

class PackageGenerationEndsEvent extends Event
{
    const NAME = 'package.generation.ends';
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
