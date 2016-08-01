<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Method({"GET"})
 */
class DefaultController extends Controller
{
    use Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'landing-page';
    }
    /**
     * @Route("/", name="homepage")
     */
    public function indexAction(Request $request)
    {
        return $this->render('AppBundle:Pages:default.html.twig');
    }
    /**
     * @Route("/personal", name="personal_homepage")
     */
    public function personalAction(Request $request)
    {
        return $this->render('AppBundle:Pages:personal.html.twig');
    }
    /**
     * @Route("/business", name="business_homepage")
     */
    public function businessAction(Request $request)
    {
        return $this->render('AppBundle:Pages:business.html.twig');
    }
    /**
     * @Route("/explore", name="explore_homepage")
     */
    public function exploreAction(Request $request)
    {
        return $this->render('AppBundle:Pages:explore.html.twig');
    }
    /**
     * @Route("/terms", name="terms_homepage")
     */
    public function termsAction(Request $request)
    {
        return $this->render('AppBundle:Pages:terms.html.twig');
    }
    /**
     * @Route("/privacy", name="privacy_homepage")
     */
    public function privacyAction(Request $request)
    {
        return $this->render('AppBundle:Pages:privacy.html.twig');
    }
    /**
     * @Route("/security", name="security_homepage")
     */
    public function securityAction(Request $request)
    {
        return $this->render('AppBundle:Pages:security.html.twig');
    }
    /**
     * @Route("/contact", name="contact_homepage")
     */
    public function contactAction(Request $request)
    {
        return $this->render('AppBundle:Pages:contact.html.twig');
    }
    /**
     * @Route("/help", name="help_homepage")
     */
    public function helpAction(Request $request)
    {
        return $this->render('AppBundle:Pages:help.html.twig');
    }
    /**
     * @Route("/pricing", name="pricing_homepage")
     */
    public function pricingAction(Request $request)
    {
        return $this->render('AppBundle:Pages:pricing.html.twig');
    }
    /**
     * @Route("/whoWeAre", name="who_we_are_homepage")
     */
    public function whoWeAreAction(Request $request)
    {
        return $this->render('AppBundle:Pages:who_we_are_homepage.html.twig');
    }
    /**
     * @Route("/blog", name="blog_homepage")
     */
    public function blogAction(Request $request)
    {
        return $this->render('AppBundle:Pages:blog_homepage.html.twig');
    }
    /**
     * @Route("/howItWorks", name="how_it_works_homepage")
     */
    public function howItWorksAction(Request $request)
    {
        return $this->render('AppBundle:Pages:how_it_works_homepage.html.twig');
    }
    /**
     * @Route("/api", name="api_homepage")
     */
    public function apiAction(Request $request)
    {
        return $this->render('AppBundle:Pages:api.html.twig');
    }
    /**
     * @Route("/documentation", name="documentation_homepage")
     */
    public function documentationAction(Request $request)
    {
        return $this->render('AppBundle:Pages:documentation.html.twig');
    }
    /**
     * @Route("/rss", name="rss_homepage")
     */
    public function rssAction(Request $request)
    {
        return $this->render('AppBundle:Pages:rss.html.twig');
    }
    /**
     * @Route("/features", name="features_homepage")
     */
    public function featuresAction(Request $request)
    {
        return $this->render('AppBundle:Pages:features.html.twig');
    }
}
