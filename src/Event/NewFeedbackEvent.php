<?php

namespace App\Event;

use App\Entity\Feedback;
use Symfony\Component\EventDispatcher\Event;

class NewFeedbackEvent extends Event
{
    const NAME = 'feedback.new';
    /**
     * @var Feedback
     */
    public $feedback;

    public function __construct(Feedback $feedback)
    {
        $this->feedback = $feedback;
    }
}
