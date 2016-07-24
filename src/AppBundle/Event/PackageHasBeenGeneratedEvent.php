<?php
namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\Entity\WsdlPackage;

class PackageHasBeenGeneratedEvent extends Event
{
    const NAME = 'package.has.been.generated';
    /**
     * @var WsdlPackage
     */
    protected $package;
    /**
     * @param WsdlPackage $package
     */
    public function __construct(WsdlPackage $package)
    {
        $this->package = $package;
    }
    public function getPackage()
    {
        return $this->package;
    }
}
