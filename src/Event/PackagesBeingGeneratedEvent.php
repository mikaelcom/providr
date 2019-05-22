<?php

namespace App\Event;

use Symfony\Component\EventDispatcher\Event;
use App\Entity\WsdlPackage;
use App\Exception\NotAnArrayOfWsdlPackageException;

class PackagesBeingGeneratedEvent extends Event
{
    const NAME = 'packages.being.generated';
    /**
     * @var WsdlPackage[]
     */
    protected $packages;

    /**
     * @param WsdlPackage[] $packages
     *
     * @throws NotAnArrayOfWsdlPackageException
     */
    public function __construct(array $packages)
    {
        foreach ($packages as $package) {
            if (!$package instanceof WsdlPackage) {
                throw new NotAnArrayOfWsdlPackageException();
            }
        }
        $this->packages = $packages;
    }

    public function getPackages()
    {
        return $this->packages;
    }
}
