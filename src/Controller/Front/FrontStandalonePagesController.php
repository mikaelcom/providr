<?php

namespace App\Controller\Front;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class FrontStandalonePagesController extends AbstractFrontController
{
    public static function getBodyCssClass()
    {
        return 'gray-bg';
    }

    /**
     * @Route("/terms", name="terms_homepage", methods={"GET"})
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function termsAction(Request $request)
    {
        return $this->render('Public/Pages/terms.html.twig');
    }

    /**
     * @Route("/privacy", name="privacy_homepage", methods={"GET"})
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function privacyAction(Request $request)
    {
        return $this->render('Public/Pages/privacy.html.twig');
    }
}
