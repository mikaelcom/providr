<?php

namespace App\Controller\Front;

use App\Entity\JsonResponse as JsonResponseEntity;
use App\Entity\Vote;
use App\Form\Type\VoteFormType;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/vote", methods={"POST"})
 */
class FrontVoteController extends FrontController
{
    /**
     * @Route("/feature", name="public_vote_for_feature")
     *
     * @return JsonResponse
     */
    public function voteForFeatureAction(Request $request)
    {
        $vote = new Vote();
        $form = $this->createForm(VoteFormType::class, $vote);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $this->persistAndFlush($form->getData());

                return new JsonResponse(new JsonResponseEntity($this->getVoteRepository()->getVotesPerFeature()));
            } else {
                return new JsonResponse(new JsonResponseEntity('An error occurred', true), Response::HTTP_BAD_REQUEST);
            }
        }

        return new JsonResponse();
    }
}
