<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/admin/projects")
 */
class AdminProjectController extends AdminController
{
    /**
     * @Route("/", name="admin_projects")
     * @Method({"GET"})
     */
    public function userProjectsAction(Request $request)
    {
        return $this->render('AppBundle:Admin:User/projects.html.twig');
    }
    /**
     * @Route("/{id}/view/", name="admin_view_project", requirements={"id":"\d+"})
     * @Method({"GET"})
     */
    public function userViewProjectAction(Request $request)
    {
        return $this->render('AppBundle:Admin:User/view_project.html.twig');
    }
    /**
     * @Route("/{id}/edit/", name="admin_edit_project", requirements={"id":"\d+"})
     * @Method({"GET","POST"})
     */
    public function userEditProjectAction(Request $request)
    {
        return $this->render('AppBundle:Admin:User/edit_project.html.twig');
    }
    /**
     * @Route("/new/", name="admin_new_project")
     * @Method({"GET","POST"})
     */
    public function userNewProjectAction(Request $request)
    {
        return $this->render('AppBundle:Admin:User/new_project.html.twig');
    }
}

