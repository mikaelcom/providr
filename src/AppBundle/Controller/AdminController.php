<?php
namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use AppBundle\Entity\Wsdl;
use AppBundle\Repository\WsdlRepository;
use AppBundle\Repository\WsdlVersionRepository;
use AppBundle\Repository\WsdlPackageRepository;
use AppBundle\File\WsdlPackageContainerAwareFile;
use AppBundle\File\WsdlVersionContainerAwareFile;
use AppBundle\File\WsdlContainerAwareFile;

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
    public function getUserId()
    {
        /** @var \AppBundle\Entity\User $user */
        $user = $this->getUser();
        return $user->getId();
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
    public function getProjects()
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
        return false;
    }
    /**
     * @return WsdlRepository
     */
    public function getWsdlRepository()
    {
        return $this->getDoctrine()->getRepository('AppBundle:Wsdl');
    }
    /**
     * @return WsdlVersionRepository
     */
    public function getWsdlVersionRepository()
    {
        return $this->getDoctrine()->getRepository('AppBundle:WsdlVersion');
    }
    /**
     * @return WsdlPackageRepository
     */
    public function getWsdlPackageRepository()
    {
        return $this->getDoctrine()->getRepository('AppBundle:WsdlPackage');
    }
    /**
     * @return WsdlPackageContainerAwareFile
     */
    public function getWsdlPackageFile()
    {
        return $this->get('providr.wsdl_package_file');
    }
    /**
     * @return WsdlVersionContainerAwareFile
     */
    public function getWsdlVersionFile()
    {
        return $this->get('providr.wsdl_version_file');
    }
    /**
     * @return WsdlContainerAwareFile
     */
    public function getWsdlFile()
    {
        return $this->get('providr.wsdl_file');
    }
}
