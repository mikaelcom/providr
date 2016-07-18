<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/admin")
 */
class AdminDashboardController extends AdminController
{
    /**
     * @Route("/dashboard", name="admin_dashboard")
     * @Method({"GET"})
     */
    public function dashboardAction(Request $request)
    {
        return $this->render('AppBundle:Admin:dashboard.html.twig');
    }
}

