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
    public function getUserName()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return $user->getUsername();
    }
    public function getUserEmail()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return $user->getEmail();
    }
    public function getUserOptin()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return $user->getOptin();
    }
    public function getUserFullName()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return ucwords($user->getFullName());
    }
    public function getUserShortName()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return substr($user->getFullName(), 0, 1);
    }
    public function getUserProjects()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return $user->getWsdls();
    }
    public function displayLeftMenu()
    {
        return true;
    }
    public function displaySearch()
    {
        return true;
    }
}
