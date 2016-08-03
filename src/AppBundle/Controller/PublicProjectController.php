<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/project/{id}", requirements={"id":"\d+"})
 * @Method({"GET"})
 */
class PublicProjectController extends Controller
{
    use Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("", name="public_project")
     */
    public function indexAction(Request $request)
    {
        return $this->render('AppBundle:Project:view_project.html.twig', array(
            'project' => $this->getWsdlRepository()
                ->findOnePublicProjectById($request->attributes->getInt('id'))
        ));
    }
}
