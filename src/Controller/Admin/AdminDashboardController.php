<?php

namespace App\Controller\Admin;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/admin/dashboard")
 */
class AdminDashboardController extends AdminController
{
    /**
     * @Route("", name="admin_dashboard", methods={"GET"})
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function dashboardAction(Request $request)
    {
        return $this->render('Admin/dashboard.html.twig');
    }
}
