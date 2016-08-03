<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/project/{id}/version/{versionId}/package/{packageId}", requirements={"id":"\d+","versionId":"\d+","packageId":"\d+"})
 * @Method({"GET"})
 */
class PublicProjectPackageController extends Controller
{
    use Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("", name="public_project_package")
     */
    public function indexAction(Request $request)
    {
        return $this->render('AppBundle:Project:homepage.html.twig', array(
            'project' => $this->getWsdlRepository()
                ->findOnePublicProjectByIdAndName($request->attributes->get('id'), $request->attributes->get('name'))
        ));
    }
}
