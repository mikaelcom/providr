<?php

namespace AppBundle\EventListener;

use AppBundle\Event\StripeEvent;

class StripeListener extends AbstractListener
{
    /**
     * @param StripeEvent $event
     */
    public function onStripeEvent(StripeEvent $event)
    {
    }
}
