<?php

namespace App\EventListener;

use App\Event\NewFeedbackEvent;

class FeedbackListener extends AbstractListener
{
    /**
     * @param NewFeedbackEvent $event
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    public function onNewFeedback(NewFeedbackEvent $event)
    {
        /*
         * Send notification email
         */
        $this->getEmailer()->sendAdminTplLater('email.feedback.new', 'Email/new_feedback.html.twig', [
            'feedback' => $event->feedback,
        ]);
    }
}
