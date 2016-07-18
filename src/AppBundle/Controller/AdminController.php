<?php
namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;

class AdminController extends Controller
{
    use Traits\Controller;
    /**
     * Default upper ID
     * @return string
     */
    public static function getUpperID()
    {
        return 'wrapper';
    }
    public function getUserFullName()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return ucwords($user->getUsername());
    }
    public function getUserShortName()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return substr($user->getUsername(), 0, 1);
    }
}
