<?php

namespace App\Security\Voter;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use App\Entity\User;
use App\Entity\Wsdl;

class ProjectVoter extends AbstractProjectVoter
{
    /**
     * Check if the current user can access a private project:
     * - user must be logged in
     * - user must own the project
     * - user must have an active private plan.
     *
     * @var string
     */
    const ACCESS_PRIVATE_PROJECT = 'access_private_project';

    /**
     * {@inheritdoc}
     *
     * @see \Symfony\Component\Security\Core\Authorization\Voter\Voter::supports()
     */
    protected function supports($attribute, $subject)
    {
        return in_array($attribute, [
            self::ACCESS_PRIVATE_PROJECT,
        ], true);
    }

    /**
     * {@inheritdoc}
     *
     * @see \Symfony\Component\Security\Core\Authorization\Voter\Voter::voteOnAttribute()
     */
    protected function voteOnAttribute($attribute, $subject, TokenInterface $token)
    {
        $result = false;
        $method = implode('', explode('_', sprintf('voteOn%s', ucwords($attribute, '_'))));
        if (method_exists($this, $method)) {
            $result = $this->$method($token->getUser(), $subject);
        }

        return $result;
    }

    /**
     * @param User $user
     * @param Wsdl $wsdl
     *
     * @return bool
     *
     * @throws \Exception
     */
    private function voteOnAccessPrivateProject(User $user = null, Wsdl $wsdl)
    {
        if ($wsdl->isPublic()) {
            return true;
        }
        if (!$user instanceof User) {
            return false;
        }
        if ($wsdl->getUser()->getId() !== $user->getId()) {
            return false;
        }
        if (!$user->canHavePrivateProject()) {
            return false;
        }

        return true;
    }
}
