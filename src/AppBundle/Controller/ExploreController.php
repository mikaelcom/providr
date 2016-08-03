<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Method({"GET"})
 */
class ExploreController extends Controller
{
    use Traits\Controller;
    const LIMIT = 5;
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("/explore", name="explore_homepage")
     */
    public function exploreAction(Request $request)
    {
        return $this->render('AppBundle:Pages:explore.html.twig', array(
            'pagination' => $this->get('knp_paginator')
                ->paginate($this->getWsdlRepository()
                ->findPublicProjects(), $request->query->getInt('p', 1), self::LIMIT)
        ));
    }
}
