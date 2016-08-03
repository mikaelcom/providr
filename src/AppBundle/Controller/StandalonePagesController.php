<?php
namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;

class StandalonePagesController extends Controller
{
    use Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'gray-bg';
    }
    /**
     * @Route("/terms", name="terms_homepage")
     * @Method({"GET"})
     */
    public function termsAction(Request $request)
    {
        return $this->render('AppBundle:Pages:terms.html.twig');
    }
    /**
     * @Route("/privacy", name="privacy_homepage")
     * @Method({"GET"})
     */
    public function privacyAction(Request $request)
    {
        return $this->render('AppBundle:Pages:privacy.html.twig');
    }
}
