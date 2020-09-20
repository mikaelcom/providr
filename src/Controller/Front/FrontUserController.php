<?php

namespace App\Controller\Front;

use App\Entity\User;
use Symfony\Component\Routing\Annotation\Route;

class FrontUserController extends AbstractFrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }

    /**
     * @Route("/user/{id}", name="public_view_user_profile", requirements={"id":"\d+"}, methods={"GET"})
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function viewUserProfileAction(User $user)
    {
        return $this->render('Public/User/view_profile.html.twig', [
            'projects' => $this->getWsdlRepository()->findPublicProjectsByUser($user),
            'user' => $user,
        ]);
    }
}
