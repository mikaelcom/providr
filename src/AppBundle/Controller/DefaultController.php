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
     * @Route("", name="homepage")
     */
    public function indexAction(Request $request)
    {
        return $this->render('AppBundle:Pages:default.html.twig');
    }
}
