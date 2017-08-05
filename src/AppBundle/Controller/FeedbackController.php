<?php

namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Form\Type\FeedbackFormType;
use AppBundle\Entity\Feedback;
use Symfony\Component\HttpFoundation\JsonResponse;
use AppBundle\Event\NewFeedbackEvent;

/**
 * @Method({"POST"})
 * @Route("/feedback")
 */
class FeedbackController extends Controller
{
    use Traits\Controller;
    /**
     * @Route("/ajax", name="send_ajax_feedback", condition="request.isXmlHttpRequest()")
     * @param Request $request
     */
    public function sendAjaxFeedbackAction(Request $request)
    {
        return new JsonResponse($this->handleFeedbackRequest($request));
    }
    /**
     * @param Request $request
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
