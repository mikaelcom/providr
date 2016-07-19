<?php
namespace UserBundle\Controller;

use FOS\UserBundle\Controller\SecurityController as BaseController;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\User;

class SecurityController extends BaseController
{
    use \AppBundle\Controller\Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'login-page access-page has-full-screen-bg';
    }
    public static function getUpperCssClass()
    {
        return 'upper-wrapper';
    }
    public static function getDisplayNav()
    {
        return false;
    }
    public function loginAction(Request $request)
    {
        /** @var User $user */
        $user = $this->getUser();
        if ($user instanceof User) {
            return $this->redirectToRoute('admin_dashboard');
        } else {
            return parent::loginAction($request);
        }
    }
}
