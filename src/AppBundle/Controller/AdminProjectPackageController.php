<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\PackageCreation;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\HttpFoundation\Response;

/**
 * @Route("/admin/projects/{id}/versions/{versionId}/packages", requirements={"id":"\d+","versionId":"\d+"})
 */
class AdminProjectPackageController extends AdminController
{
    /**
     * @Route("/{packageId}/delete", name="admin_delete_project_package", requirements={"packageId":"\d+"})
     * @Method({"DELETE"})
     */
    public function deleteAction(Request $request)
    {
        if ($this->validateDeleteForm($request, $request->attributes->get('packageId'))) {
            $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
            $this->getWsdlPackageRepository()->markAsToBeDeleted($package->getId());
            return $this->redirectToRoute('admin_view_project_version', array(
                'id' => $request->attributes->get('id'),
                'versionId' => $request->attributes->get('versionId')
            ));
        }
    }
    /**
     * @Route("/{packageId}/download", name="admin_download_project_package", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function downloadPackageAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->sendDownload($this->getWsdlPackageFile()
            ->setPackage($package)
            ->getZipPath());
    }
    /**
     * @param WsdlVersion $version
     * @return FormInterface
     */
    protected function getNewProjectPackageForm(WsdlVersion $version)
    {
        $form = $this->createFormBuilder(new PackageCreation(), array(
            'csrf_protection' => true
        ))->add('name', TextType::class, array(
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'project.name'
        ));
        $this->addOptionsToForm($form, $version);
        return $form->getForm();
    }
    /**
     * @Route("/new", name="admin_new_project_package")
     * @Method({"GET","POST"})
     */
    public function newAction(Request $request)
    {
        $version = $this->getWsdlVersionRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $this->getUser());
        $form = $this->getNewProjectPackageForm($version);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $packageCreation = $form->getData();
            if ($packageCreation instanceof PackageCreation) {
                // Wsdl Package
                $em = $this->getDoctrine()->getManager();
                $em->persist($packageCreation->hydrateWsdlPackage($version));
                $em->flush();
            }
            return $this->redirectToRoute('admin_view_project_version', array(
                'id' => $request->attributes->get('id'),
                'versionId' => $request->attributes->get('versionId')
            ));
        }
        return $this->render('AppBundle:Admin:Project/new_project_package.html.twig', array(
            'entity' => $version->getWsdl(),
            'entityVersion' => $version,
            'form' => $form->createView(),
            'options' => PackageCreation::getAllowedOptions(),
            'data' => $form->getData()
        ));
    }
    /**
     * @Route("/{packageId}/dir/{dirName}", name="admin_view_project_package_directory", requirements={"packageId":"\d+","dirName":".*"})
     * @Method({"GET"})
     */
    public function viewDirectoryAction(Request $request)
    {
        $dirName = $request->attributes->get('dirName');
        if (empty($dirName)) {
            return $this->redirectToRoute('admin_view_project_package', array(
                'id' => $request->attributes->get('id'),
                'versionId' => $request->attributes->get('versionId'),
                'packageId' => $request->attributes->get('packageId')
            ), Response::HTTP_MOVED_PERMANENTLY);
        }
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, $dirName);
    }
    /**
     * @Route("/{packageId}/documentation", name="admin_view_project_package_documentation", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewDocumentationAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, '', '', array(
            'tab' => 'documentation'
        ));
    }
    /**
     * @Route("/{packageId}/execution", name="admin_view_project_package_execution", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewExecutionAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, '', '', array(
            'tab' => 'execution'
        ));
    }
    /**
     * @Route("/{packageId}/file/{fileName}/download", name="admin_download_project_package_file", requirements={"packageId":"\d+","fileName":".*"})
     * @Method({"GET"})
     */
    public function downloadFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        $packageFile = $this->getWsdlPackageFile()->setPackage($package);
        $fileName = $request->attributes->get('fileName');
        return $this->sendDownload($packageFile->getFilePath($fileName));
    }
    /**
     * @Route("/{packageId}/file/{fileName}/raw", name="admin_view_raw_project_package_file", requirements={"packageId":"\d+","fileName":".*"})
     * @Method({"GET"})
     */
    public function viewRawFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        $packageFile = $this->getWsdlPackageFile()->setPackage($package);
        $fileName = $request->attributes->get('fileName');
        return $this->renderRaw($packageFile->getFilePath($fileName));
    }
    /**
     * @Route("/{packageId}/file/{fileName}", name="admin_view_project_package_file", requirements={"packageId":"\d+","fileName":".*"})
     * @Method({"GET"})
     */
    public function viewFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, null, $request->attributes->get('fileName'));
    }
    /**
     * @Route("/{packageId}/options", name="admin_view_project_package_options", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewOptionsAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, '', '', array(
            'tab' => 'options'
        ));
    }
    /**
     * @Route("/{packageId}", name="admin_view_project_package", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewPackageAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package);
    }
}
