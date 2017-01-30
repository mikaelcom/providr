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
    private $event;
    /**
     * @param EventStripe $event
     */
    public function __construct(EventStripe $event)
    {
        $this->event = $event;
    }
    /**
     * @return string
     */
    public function getType()
    {
        return $this->event->type;
    }
    /**
     * @return string
     */
    public function getCustomerId()
    {
        return $this->event->data->object->customer;
    }
}
