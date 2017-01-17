<?php

namespace AppBundle\Event;

use AppBundle\Entity\Wsdl;

class DeleteWsdlEvent extends AbstractDeleteEntityEvent
{
    const NAME = 'delete.wsdl';
    /**
     * @param Wsdl $wsdl
     */
    public function __construct(Wsdl $wsdl)
    {
        parent::__construct($wsdl);
    }
    /**
     * @return Wsdl
     */
    public function getWsdl()
    {
        return $this->getEntity();
    }
}
