<?php

namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\Entity\Wsdl;

class UpdateWsdlContentEvent extends Event
{
    const NAME = 'update.wsdl.content';
    /**
     * @var Wsdl
     */
    public $wsdl;
    /**
     * @var string
     */
    public $newContent;
    /**
     * @param Wsdl $wsdl
     * @param string $newContent
     */
    public function __construct(Wsdl $wsdl, $newContent)
    {
        $this->wsdl = $wsdl;
        $this->newContent = $newContent;
    }
}
