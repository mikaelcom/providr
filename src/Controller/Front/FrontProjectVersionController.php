<?php

namespace App\Controller\Front;

use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/project/{id}/version/{versionId}", requirements={"id":"\d+","versionId":"\d+"}, methods={"GET"})
 */
class FrontProjectVersionController extends FrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }

    /**
     * @Route("", name="public_view_project_version")
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewAction(Request $request)
    {
        $version = $this->getWsdlVersionRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'));
        $wsdl = $version->getWsdl();
        $package = $version->getLastPackage();

        return $this->renderProject($request, $wsdl, $version, $package);
    }
}
