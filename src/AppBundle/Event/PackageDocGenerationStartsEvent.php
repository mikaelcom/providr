<?php

namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\Entity\WsdlPackage;

class PackageDocGenerationStartsEvent extends Event
{
    const NAME = 'package.doc.generation.starts';
    /**
     * @var WsdlPackage $package
     */
    public $package;
    /**
     * @var \DateTime $at
     */
    public $at;
    /**
     * @param WsdlPackage $package
     * @param \DateTime $at
     */
    public function __construct(WsdlPackage $package, \DateTime $at)
    {
        $this->package = $package;
        $this->at = $at;
    }
}
