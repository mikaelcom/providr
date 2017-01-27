<?php

namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use Stripe\Event as EventStripe;

class StripeEvent extends Event
{
    const NAME = 'stripe.event';
    /**
     * @var EventStripe
     */
    public $event;
    /**
     * @param EventStripe $event
     */
    public function __construct(EventStripe $event)
    {
        $this->event = $event;
    }
}
