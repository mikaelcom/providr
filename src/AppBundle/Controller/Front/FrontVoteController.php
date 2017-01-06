<?php

namespace AppBundle\Controller\Front;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Form\Type\VoteFormType;
use AppBundle\Entity\JsonResponse as JsonResponseEntity;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use AppBundle\Entity\Vote;

/**
 * @Method({"POST"})
 * @Route("/vote")
 */
class FrontVoteController extends FrontController
{
    /**
     * @Route("/feature", name="public_vote_for_feature")
     */
    public function voteForFeatureAction(Request $request)
    {
        $vote = new Vote();
        $form = $this->createForm(VoteFormType::class, $vote);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $em = $this->getDoctrine()->getManager();
                $em->persist($form->getData());
                $em->flush();
                return new JsonResponse(new JsonResponseEntity($this->getVoteRepository()->getVotesPerFeature()));
            } else {
                return new JsonResponse(new JsonResponseEntity('An error occurred', true), Response::HTTP_BAD_REQUEST);
            }
        }
        return new JsonResponse();
    }
}
