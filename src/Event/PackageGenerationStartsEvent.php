<?php

namespace App\Event;

use DateTime;
use Symfony\Component\EventDispatcher\Event;
use App\Entity\WsdlPackage;

class PackageGenerationStartsEvent extends Event
{
    const NAME = 'package.generation.starts';
    /**
     * @var WsdlPackage
     */
    public $package;
    /**
     * @var DateTime
     */
    public $at;

    /**
     * @param WsdlPackage $package
     * @param DateTime    $at
     */
    public function __construct(WsdlPackage $package, DateTime $at)
    {
        $this->package = $package;
        $this->at = $at;
    }
}
