<?php

namespace AppBundle\Controller\Front;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use AppBundle\Entity\User;

/**
 * @Method({"GET"})
 */
class FrontUserController extends AbstractFrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("/user/{id}", name="public_view_user_profile", requirements={"id":"\d+"})
     */
    public function viewUserProfileAction(User $user)
    {
        return $this->render('AppBundle:Public:User/view_profile.html.twig', array(
            'projects' => $this->getWsdlRepository()->findPublicProjectsByUser($user),
            'user' => $user,
        ));
    }
}
