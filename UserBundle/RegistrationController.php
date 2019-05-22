<?php

namespace App\Controller\UserBundle;

use FOS\UserBundle\Controller\RegistrationController as BaseController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

class RegistrationController extends BaseController
{
    use App\Controller\Traits\Controller;

    public static function getBodyCssClass()
    {
        return 'gray-bg';
    }

    public static function getUpperCssClass()
    {
        return 'upper-wrapper';
    }

    public function registerAction(Request $request)
    {
        $response = parent::registerAction($request);
        if ($response instanceof RedirectResponse) {
            $this->addFlash('notification', 'registration.confirmed');

            return $this->redirectToRoute('admin_dashboard');
        }

        return $response;
    }
}
