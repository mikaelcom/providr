<?php

namespace App\Event;

use App\Entity\WsdlPackage;
use DateTime;
use Symfony\Component\EventDispatcher\Event;

class PackageDocGenerationStartsEvent extends Event
{
    const NAME = 'package.doc.generation.starts';
    /**
     * @var WsdlPackage
     */
    public $package;
    /**
     * @var DateTime
     */
    public $at;

    public function __construct(WsdlPackage $package, DateTime $at)
    {
        $this->package = $package;
        $this->at = $at;
    }
}
