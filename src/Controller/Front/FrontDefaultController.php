<?php

namespace App\Controller\Front;

use App\Entity\FeatureVote;
use App\Form\Type\VoteFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("", name="homepage", methods={"GET"})
 */
class FrontDefaultController extends AbstractFrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page';
    }

    public function __invoke(Request $request)
    {
        return $this->render('Public/Pages/default.html.twig', [
            'vote_for_feature_form' => $this->createForm(VoteFormType::class, new FeatureVote(), [
                'action' => $this->getUrl('vote_for_feature'),
                'attr' => [
                    'id' => 'voteForFeature-form',
                ],
            ])->createView(),
            'votes' => $this->getVoteRepository()->getVotesPerFeature(),
        ]);
    }
}
