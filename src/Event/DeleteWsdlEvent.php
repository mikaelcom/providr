<?php

namespace App\Event;

use App\Entity\Wsdl;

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
     * @return return
     */
    public function getWsdl()
    {
        return $this->getEntity();
    }
}
