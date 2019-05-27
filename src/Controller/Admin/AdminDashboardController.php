<?php

namespace App\Controller\Admin;

use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/admin/dashboard")
 */
class AdminDashboardController extends AdminController
{
    /**
     * @Route("", name="admin_dashboard", methods={"GET"})
     *
     * @param Request $request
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
