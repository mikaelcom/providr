<?php
namespace AppBundle\Controller\Front;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @Route("/project/{id}/version/{versionId}/package/{packageId}", requirements={"id":"\d+","versionId":"\d+","packageId":"\d+"})
 * @Method({"GET"})
 */
class FrontProjectPackageController extends FrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("/download", name="public_download_project_package")
     * @Method({"GET"})
     */
    public function downloadPackageAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));
        $this->getWsdlPackageRepository()->updatePackageDownloadCount($package);
        return $this->sendDownload($this->getWsdlPackageFile()
            ->setPackage($package)
            ->getZipPath());
    }
    /**
     * @Route("", name="public_view_project_package")
     */
    public function viewAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package);
    }
    /**
     * @Route("/options", name="public_view_project_package_options")
     * @Method({"GET"})
     */
    public function viewOptionsAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, '', '', array(
            'tab' => 'options'
        ));
    }
    /**
     * @Route("/dir/{dirName}", name="public_view_project_package_directory", requirements={"dirName":".*"})
     * @Method({"GET"})
     */
    public function viewDirectoryAction(Request $request)
    {
        $dirName = $request->attributes->get('dirName');
        if (empty($dirName)) {
            return $this->redirectToRoute('public_view_project_package', array(
                'id' => $request->attributes->getInt('id'),
                'versionId' => $request->attributes->getInt('versionId'),
                'packageId' => $request->attributes->getInt('packageId')
            ), Response::HTTP_MOVED_PERMANENTLY);
        }
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, $dirName);
    }
    /**
     * @Route("/file/{fileName}/download", name="public_download_project_package_file", requirements={"fileName":".*"})
     * @Method({"GET"})
     */
    public function downloadFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));
        $packageFile = $this->getWsdlPackageFile()->setPackage($package);
        $fileName = $request->attributes->get('fileName');
        return $this->sendDownload($packageFile->getFilePath($fileName));
    }
    /**
     * @Route("/file/{fileName}/raw", name="public_view_raw_project_package_file", requirements={"fileName":".*"})
     * @Method({"GET"})
     */
    public function viewRawFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));
        $packageFile = $this->getWsdlPackageFile()->setPackage($package);
        $fileName = $request->attributes->get('fileName');
        return $this->renderRaw($packageFile->getFilePath($fileName));
    }
    /**
     * @Route("/file/{fileName}", name="public_view_project_package_file", requirements={"fileName":".*"})
     * @Method({"GET"})
     */
    public function viewFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, null, $request->attributes->get('fileName'));
    }
}
