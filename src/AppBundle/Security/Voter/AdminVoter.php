<?php

namespace AppBundle\Security\Voter;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use AppBundle\Controller\Admin\AbstractAdminController;

class AdminVoter extends AbstractProjectVoter
{
    protected function supports($attribute, $subject)
    {
        return ($subject instanceof AbstractAdminController || is_subclass_of($subject, AbstractAdminController::class));
    }
    protected function voteOnAttribute($attribute, $subject, TokenInterface $token)
    {
        if ($subject instanceof AbstractAdminController) {
            return true;
        }
        return false;
    }
}
