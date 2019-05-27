<?php

namespace App\Event;

use Symfony\Component\EventDispatcher\Event;
use App\Entity\Feedback;

class NewFeedbackEvent extends Event
{
    const NAME = 'feedback.new';
    /**
     * @var Feedback
     */
    public $feedback;

    /**
     * @param Feedback $feedback
     */
    public function __construct(Feedback $feedback)
    {
        $this->feedback = $feedback;
    }
}
