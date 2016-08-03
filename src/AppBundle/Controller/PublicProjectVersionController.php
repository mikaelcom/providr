<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/project/{id}/version/{versionId}", requirements={"id":"\d+","versionId":"\d+"})
 * @Method({"GET"})
 */
class PublicProjectVersionController extends Controller
{
    use Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("", name="public_project_version")
     */
    public function indexAction(Request $request)
    {
        return $this->render('AppBundle:Project:homepage.html.twig', array(
            'project' => $this->getWsdlRepository()
                ->findOnePublicProjectByIdAndName($request->attributes->get('id'), $request->attributes->get('name'))
        ));
    }
}
