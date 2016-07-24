<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/admin/projects/{projectId}/versions", requirements={"projectId":"\d+"})
 */
class AdminProjectVersionController extends AdminController
{
    /**
     /**
     * @Route("/{id}/view", name="admin_view_project_version", requirements={"id":"\d+"})
     * @Method({"GET"})
     */
    public function userViewVersionAction(Request $request)
    {
        return $this->render('AppBundle:Admin:view_project.html.twig');
    }
}

