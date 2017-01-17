<?php

namespace AppBundle\Controller\Front;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/project/{id}/version/{versionId}", requirements={"id":"\d+","versionId":"\d+"})
 * @Method({"GET"})
 */
class FrontProjectVersionController extends FrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("", name="public_view_project_version")
     */
    public function viewAction(Request $request)
    {
        $version = $this->getWsdlVersionRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'));
        $wsdl = $version->getWsdl();
        $package = $version->getLastPackage();
        return $this->renderProject($request, $wsdl, $version, $package);
    }
}
