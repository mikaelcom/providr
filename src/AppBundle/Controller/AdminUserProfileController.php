<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;

/**
 * @Route("/admin/user")
 */
class AdminUserProfileController extends AdminUserController
{
    /**
     * @Route("/profile", name="admin_user_profile")
     * @Method({"GET"})
     */
    public function userProfileAction(Request $request)
    {
        return $this->render('AppBundle:Admin:User/profile.html.twig');
    }
}

