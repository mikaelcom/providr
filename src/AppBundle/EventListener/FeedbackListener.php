<?php

namespace AppBundle\EventListener;

use AppBundle\Event\NewFeedbackEvent;

class FeedbackListener extends AbstractListener
{
    /**
     * @param NewFeedbackEvent $event
     */
    public function onNewFeedback(NewFeedbackEvent $event)
    {
        /**
         * Send notification email
         */
        $this->getEmailer()->sendAdminTplLater('email.feedback.new', 'AppBundle:Email:new_feedback.html.twig', [
            'feedback' => $event->feedback,
        ]);
    }
}
