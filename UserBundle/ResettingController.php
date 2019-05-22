<?php

namespace App\Controller\UserBundle;

use FOS\UserBundle\Controller\ResettingController as BaseController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ResettingController extends BaseController
{
    use App\Controller\Traits\Controller;

    public static function getBodyCssClass()
    {
        return 'gray-bg fos-user-form';
    }

    public static function getUpperCssClass()
    {
        return 'upper-wrapper';
    }

    public function resetAction(Request $request, $token)
    {
        $response = parent::resetAction($request, $token);
        if ($response instanceof RedirectResponse) {
            return $this->redirectToRoute('admin_projects');
        }

        return $response;
    }
}
