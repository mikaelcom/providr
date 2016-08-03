<?php
namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use AppBundle\File\WsdlPackageContainerAwareFile;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\WsdlPackage;
use Symfony\Component\HttpFoundation\Request;

class PublicController extends Controller
{
    use Traits\Controller;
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
    /**
     * @param Request $request
     * @param Wsdl $wsdl
     * @param WsdlVersion $version
     * @param WsdlPackage $package
     * @param string $dirname
     * @param string $filename
     */
    protected function renderProject(Request $request, Wsdl $wsdl, WsdlVersion $version = null, WsdlPackage $package = null, $dirname = '', $filename = '', array $args = array())
    {
        $wsdlPackageFile = $this->getWsdlPackageFile();
        $file = null;
        if (isset($package)) {
            $wsdlPackageFile->setPackage($package);
            if (!empty($filename)) {
                $file = $wsdlPackageFile->getFile($wsdlPackageFile->getFilePath($filename));
            }
        }
        return $this->render('AppBundle:Project:view_project.html.twig', array_merge(array(
            'entity' => $wsdl,
            'entityVersion' => $version,
            'entityPackage' => $package,
            'entityPackageFile' => $wsdlPackageFile,
            'dirname' => $dirname,
            'filename' => $filename,
            'file' => $file,
            'tab' => 'sources'
        ), $args));
    }
}
