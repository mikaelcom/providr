<?php
namespace AppBundle\Security;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use AppBundle\Controller\AbstractPublicController;

class PublicVoter extends AbstractProjectVoter
{
    protected function supports($attribute, $subject)
    {
        return ($subject instanceof AbstractPublicController || is_subclass_of($subject, AbstractPublicController::class));
    }
    protected function voteOnAttribute($attribute, $subject, TokenInterface $token)
    {
        if ($subject instanceof AbstractPublicController) {
            return in_array($attribute, array(
                self::ACTION_SOURCES,
                self::ACTION_OPTIONS
            ), true);
        }
        return false;
    }
}

