<?php

namespace App\Controller;

use App\Entity\Feedback;
use App\Event\NewFeedbackEvent;
use App\Form\Type\FeedbackFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/feedback", methods={"POST"})
 */
class FeedbackController extends AbstractController
{
    use Traits\Controller;

    /**
     * @Route("/ajax", name="send_ajax_feedback", condition="request.isXmlHttpRequest()")
     *
     * @return JsonResponse
     */
    public function sendAjaxFeedbackAction(Request $request)
    {
        return new JsonResponse($this->handleFeedbackRequest($request));
    }

    /**
     * @return bool
     */
    protected function handleFeedbackRequest(Request $request)
    {
        $feedback = new Feedback();
        $form = $this->createForm(FeedbackFormType::class, $feedback);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $feedback->setUser($this->getUser())->setReferer($request->headers->get('referer'));
            $this->persistAndFlush($form->getData());
            $this->dispatchEvent(NewFeedbackEvent::NAME, new NewFeedbackEvent($feedback));

            return true;
        }

        return false;
    }
}
