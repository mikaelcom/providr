<?php

namespace AppBundle\Security\Voter;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use AppBundle\Controller\Front\AbstractFrontController;

class FrontVoter extends AbstractProjectVoter
{
    protected function supports($attribute, $subject)
    {
        return ($subject instanceof AbstractFrontController || is_subclass_of($subject, AbstractFrontController::class));
    }
    protected function voteOnAttribute($attribute, $subject, TokenInterface $token)
    {
        if ($subject instanceof AbstractFrontController) {
            return in_array($attribute, array(
                self::ACTION_DOWNLOAD,
                self::ACTION_OPTIONS,
                self::ACTION_SOURCES,
            ), true);
        }
        return false;
    }
}
