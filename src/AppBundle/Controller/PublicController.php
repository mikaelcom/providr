<?php
namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use AppBundle\File\WsdlPackageContainerAwareFile;

class PublicController extends AbstractPublicController
{
    /**
     * @param WsdlPackageContainerAwareFile $packageFile
     * @param string $message
     * @return string
     */
    public function cleanExceptionMessage(WsdlPackageContainerAwareFile $packageFile, $message)
    {
        $message = str_replace($packageFile->getVersionDir() . '/', '', $message);
        return $message;
    }
    public function displayLeftMenu()
    {
        return false;
    }
    public function displaySearch()
    {
        return false;
    }
}
