<?php

namespace App\Event;

use App\Entity\WsdlPackage;

class DeletePackageEvent extends AbstractDeleteEntityEvent
{
    const NAME = 'delete.package';

    /**
     * @param WsdlPackage $package
     */
    public function __construct(WsdlPackage $package)
    {
        parent::__construct($package);
    }

    /**
     * @return WsdlPackage
     */
    public function getPackage()
    {
        return $this->getEntity();
    }
}
