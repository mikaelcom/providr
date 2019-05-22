<?php

namespace App\Controller\Front;

use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @Route("/project/{id}/version/{versionId}/package/{packageId}", requirements={"id":"\d+","versionId":"\d+","packageId":"\d+"}, methods={"GET"})
 */
class FrontProjectPackageController extends FrontController
{
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }

    /**
     * @Route("/download", name="public_download_project_package")
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\NonUniqueResultException
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function downloadPackageAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));
        $this->getWsdlPackageRepository()->updatePackageDownloadCount($package);

        return $this->sendDownload($this->getWsdlPackageFile()->setPackage($package)->getZipPath());
    }

    /**
     * @Route("", name="public_view_project_package")
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package);
    }

    /**
     * @Route("/options", name="public_view_project_package_options")
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewOptionsAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, '', '', [
            'tab' => 'options',
        ]);
    }

    /**
     * @Route("/dir/{dirName}", name="public_view_project_package_directory", requirements={"dirName":".*"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewDirectoryAction(Request $request)
    {
        $dirName = $request->attributes->get('dirName');
        if (empty($dirName)) {
            return $this->redirectToRoute('public_view_project_package', [
                'id' => $request->attributes->getInt('id'),
                'versionId' => $request->attributes->getInt('versionId'),
                'packageId' => $request->attributes->getInt('packageId'),
            ], Response::HTTP_MOVED_PERMANENTLY);
        }
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, $dirName);
    }

    /**
     * @Route("/file/{fileName}/download", name="public_download_project_package_file", requirements={"fileName":".*"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\NonUniqueResultException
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
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\NonUniqueResultException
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
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOnePublicByIds($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'));

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, null, $request->attributes->get('fileName'));
    }
}
