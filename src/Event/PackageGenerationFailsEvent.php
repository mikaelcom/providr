<?php

namespace App\Event;

use DateTime;
use Exception;
use Symfony\Component\EventDispatcher\Event;
use App\Entity\WsdlPackage;

class PackageGenerationFailsEvent extends Event
{
    const NAME = 'package.generation.fails';
    /**
     * @var WsdlPackage
     */
    public $package;
    /**
     * @var DateTime
     */
    public $at;
    /**
     * @var Exception
     */
    public $exception;

    /**
     * @param WsdlPackage $package
     * @param DateTime    $at
     * @param Exception   $exception
     */
    public function __construct(WsdlPackage $package, DateTime $at, Exception $exception)
    {
        $this->package = $package;
        $this->at = $at;
        $this->exception = $exception;
    }
}
