<?php

namespace App\Controller\Front;

use Symfony\Component\Routing\Annotation\Route;
use App\Entity\User;

class FrontUserController extends AbstractFrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }

    /**
     * @Route("/user/{id}", name="public_view_user_profile", requirements={"id":"\d+"}, methods={"GET"})
     *
     * @param User $user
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
