<?php

namespace AppBundle\Controller\Front;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Form\Type\VoteFormType;
use AppBundle\Entity\FeatureVote;

/**
 * @Method({"GET"})
 */
class FrontDefaultController extends AbstractFrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page';
    }
    /**
     * @Route("", name="homepage")
     */
    public function indexAction(Request $request)
    {
        return $this->render('AppBundle:Public:Pages/default.html.twig', [
            'vote_for_feature_form' => $this->createForm(VoteFormType::class, new FeatureVote(), [
                'action' => $this->getUrl('vote_for_feature'),
                'attr' => [
                    'id' => 'voteForFeature-form',
                ],
            ])->createView(),
            'votes' => $this->getVoteRepository()->getVotesPerFeature(),
        ]);
    }
    /**
     * @Route("sitemap.xml", name="sitemap", defaults={"_format"="xml"})
     */
    public function sitemapAction(Request $request)
    {
        return $this->render('AppBundle:Public:Pages/sitemap.xml.twig', [
            'urlSet' => $this->get('providr.sitemap')->getUrls(),
        ]);
    }
}
