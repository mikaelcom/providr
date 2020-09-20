<?php

namespace App\Event;

use App\Entity\Wsdl;
use Symfony\Component\EventDispatcher\Event;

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
     * @param string $newContent
     */
    public function __construct(Wsdl $wsdl, $newContent)
    {
        $this->wsdl = $wsdl;
        $this->newContent = $newContent;
    }
}
