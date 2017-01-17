<?php

namespace AppBundle\Event;

use AppBundle\Entity\WsdlVersion;

class DeleteVersionEvent extends AbstractDeleteEntityEvent
{
    const NAME = 'delete.version';
    /**
     * @param WsdlVersion $version
     */
    public function __construct(WsdlVersion $version)
    {
        parent::__construct($version);
    }
    /**
     * @return WsdlVersion
     */
    public function getVersion()
    {
        return $this->getEntity();
    }
}
