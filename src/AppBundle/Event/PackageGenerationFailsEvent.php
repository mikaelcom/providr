<?php

namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\Entity\WsdlPackage;

class PackageGenerationFailsEvent extends Event
{
    const NAME = 'package.generation.fails';
    /**
     * @var WsdlPackage $package
     */
    public $package;
    /**
     * @var \DateTime $at
     */
    public $at;
    /**
     * @var \Exception $exception
     */
    public $exception;
    /**
     * @param WsdlPackage $package
     * @param \DateTime $at
     * @param \Exception $exception
     */
    public function __construct(WsdlPackage $package, \DateTime $at, \Exception $exception)
    {
        $this->package = $package;
        $this->at = $at;
        $this->exception = $exception;
    }
}
