<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\Type\FeedbackFormType;
use App\Entity\Feedback;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Event\NewFeedbackEvent;

/**
 * @Route("/feedback", methods={"POST"})
 */
class FeedbackController extends AbstractController
{
    use Traits\Controller;

    /**
     * @Route("/ajax", name="send_ajax_feedback", condition="request.isXmlHttpRequest()")
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function sendAjaxFeedbackAction(Request $request)
    {
        return new JsonResponse($this->handleFeedbackRequest($request));
    }

    /**
     * @param Request $request
     *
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
