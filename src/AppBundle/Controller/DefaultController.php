<?php

namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

class DefaultController extends Controller
{
    use Traits\Controller;
    /**
     * @Route("/", name="homepage")
     */
    public function indexAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:default.html.twig');
    }
    /**
     * @Route("/personal", name="personal_homepage")
     */
    public function personalAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:personal.html.twig');
    }
    /**
     * @Route("/business", name="business_homepage")
     */
    public function businessAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:business.html.twig');
    }
    /**
     * @Route("/explore", name="explore_homepage")
     */
    public function exploreAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:explore.html.twig');
    }
    /**
     * @Route("/terms", name="terms_homepage")
     */
    public function termsAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:terms.html.twig');
    }
    /**
     * @Route("/privacy", name="privacy_homepage")
     */
    public function privacyAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:privacy.html.twig');
    }
    /**
     * @Route("/security", name="security_homepage")
     */
    public function securityAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:security.html.twig');
    }
    /**
     * @Route("/contact", name="contact_homepage")
     */
    public function contactAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:contact.html.twig');
    }
    /**
     * @Route("/help", name="help_homepage")
     */
    public function helpAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:help.html.twig');
    }
    /**
     * @Route("/pricing", name="pricing_homepage")
     */
    public function pricingAction(Request $request)
    {
        return $this->render('AppBundle:Layouts:pricing.html.twig');
    }
}
