<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/project/{id}", requirements={"id":"\d+"})
 * @Method({"GET"})
 */
class PublicProjectController extends PublicController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("", name="public_view_project")
     */
    public function viewAction(Request $request)
    {
        $wsdl = $this->getWsdlRepository()->findOnePublicProjectById($request->attributes->getInt('id'));
        $version = $wsdl->getLastVersion();
        $package = $version ? $version->getLastPackage() : null;
        return parent::renderProject($request, $wsdl, $version, $package);
    }
}
