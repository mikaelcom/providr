<?php

namespace App\Controller\Front;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/project/{id}", requirements={"id":"\d+"}, methods={"GET"})
 */
class FrontProjectController extends FrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }

    /**
     * @Route("", name="public_view_project")
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewAction(Request $request)
    {
        $wsdl = $this->getWsdlRepository()->findOnePublicProjectById($request->attributes->getInt('id'));
        $version = $wsdl->getLastVersion();
        $package = $version ? $version->getLastPackage() : null;

        return parent::renderProject($request, $wsdl, $version, $package);
    }
}
