<?php

namespace App\Controller\Admin;

use App\File\WsdlContainerAwareFile;
use App\File\WsdlPackageContainerAwareFile;
use App\File\WsdlVersionContainerAwareFile;
use App\Form\DataToStructMapper;
use App\ServiceType\ServiceCaller;
use InvalidArgumentException;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormBuilder;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use App\Entity\WsdlVersion;
use App\Entity\PackageCreation;
use App\ClassInspector\Inspector;
use App\ClassInspector\AbstractGeneratedStruct;
use App\ClassInspector\Struct;
use App\ClassInspector\StructArray;
use App\ClassInspector\StructEnum;
use App\Form\StructFieldGenerator;
use Symfony\Component\HttpFoundation\JsonResponse;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * @Route("/admin/project/{id}/version/{versionId}/package", requirements={"id":"\d+","versionId":"\d+"})
 */
class AdminProjectPackageController extends AdminController
{
    /**
     * @Route("/{packageId}/delete", name="admin_delete_project_package", requirements={"packageId":"\d+"}, methods={"DELETE"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function deleteAction(Request $request)
    {
        if ($this->validateDeleteForm($request, $request->attributes->getInt('packageId'))) {
            $package = $this->getPackage($request);
            if ($package->canBeDeleted()) {
                $this->getWsdlPackageRepository()->markAsToBeDeleted($package->getId());
            }

            return $this->redirectToRoute('admin_view_project_version', [
                'id' => $request->attributes->getInt('id'),
                'versionId' => $request->attributes->getInt('versionId'),
            ]);
        }
    }

    /**
     * @Route("/{packageId}/download", name="admin_download_project_package", requirements={"packageId":"\d+"}, methods={"GET"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     *
     * @throws \App\Exception\UndefinedPropertyException
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function downloadPackageAction(Request $request)
    {
        return $this->sendDownload($this->getWsdlPackageFile()->setPackage($this->getPackage($request))->getZipPath());
    }

    /**
     * @param WsdlVersion $version
     *
     * @return \Symfony\Component\Form\FormInterface
     */
    protected function getNewProjectPackageForm(WsdlVersion $version)
    {
        $form = $this->createFormBuilder(new PackageCreation(), [
            'csrf_protection' => true,
        ])->add('name', TextType::class, [
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'project.name',
            'data' => $version->displayName(),
        ]);
        $this->addOptionsToForm($form, $version);

        return $form->getForm();
    }

    /**
     * @Route("/new", name="admin_new_project_package", methods={"GET","POST"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function newAction(Request $request)
    {
        $version = $this->getVersion($request);
        $form = $this->getNewProjectPackageForm($version);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $packageCreation = $form->getData();
            if ($packageCreation instanceof PackageCreation) {
                $this->persistAndFlush($packageCreation->hydrateWsdlPackage($version));
            }

            return $this->redirectToRoute('admin_view_project_version', [
                'id' => $request->attributes->getInt('id'),
                'versionId' => $request->attributes->getInt('versionId'),
            ]);
        }

        return $this->render('Admin/Project/new_project_package.html.twig', [
            'entity' => $version->getWsdl(),
            'entityVersion' => $version,
            'form' => $form->createView(),
            'options' => PackageCreation::getAllowedOptions(),
            'data' => $form->getData(),
        ]);
    }

    /**
     * @Route("/{packageId}/dir/{dirName}", name="admin_view_project_package_directory", requirements={"packageId":"\d+","dirName":".*"}, methods={"GET"})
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
            return $this->redirectToRoute('admin_view_project_package', [
                'id' => $request->attributes->getInt('id'),
                'versionId' => $request->attributes->getInt('versionId'),
                'packageId' => $request->attributes->getInt('packageId'),
            ], Response::HTTP_MOVED_PERMANENTLY);
        }
        $package = $this->getPackage($request);

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, $dirName);
    }

    /**
     * @Route("/{packageId}/documentation/{fileName}", name="admin_view_project_package_documentation", requirements={"packageId":"\d+","fileName":".*"}, methods={"GET"})
     *
     * @param Request $request
     * @param $fileName
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewDocumentationAction(Request $request, $fileName)
    {
        $package = $this->getPackage($request);

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, '', '', [
            'tab' => 'documentation',
            'docFileName' => $fileName,
        ]);
    }

    /**
     * @Route("/{packageId}/execution", name="admin_view_project_package_execution", requirements={"packageId":"\d+"}, methods={"GET"})
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     * @throws \ReflectionException
     */
    public function viewExecutionAction(Request $request)
    {
        $package = $this->getPackage($request);
        $classInspector = $this->getPackageInspector($package);

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, '', '', [
            'tab' => 'execution',
            'operations' => $classInspector->getServicesOperations(),
        ]);
    }

    /**
     * @Route("/{packageId}/execution/{operation}/formpart", name="admin_view_project_package_execution_operation_formpart", requirements={"packageId":"\d+","operation":".*"}, condition="request.isXmlHttpRequest()", methods={"GET"})
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     * @throws \ReflectionException
     */
    public function viewExecutionFormPartAction(Request $request)
    {
        $package = $this->getPackage($request);
        $this->setWsdl($package->getWsdlVersion()
            ->getWsdl())
            ->setWsdlVersion($package->getWsdlVersion())
            ->setWsdlPackage($package);
        $classInspector = $this->getPackageInspector($package);
        $form = $this->createFormBuilder(null, [
            'csrf_protection' => false,
        ]);
        $structType = str_replace('$', '\\', $request->query->get('struct_type'));
        $structClass = $classInspector->getStructClass($structType);
        if (!$structClass || !$structClass->getFileName()) {
            $structClass = $classInspector->getArrayClass($structType);
            if (!$structClass || !$structClass->getFileName()) {
                $struct = new StructEnum($classInspector, $structClass);
            } else {
                $struct = new StructArray($classInspector, $structClass);
            }
        } else {
            $struct = new Struct($classInspector, $structClass);
        }
        $this->addFieldsFromParameter($form, $struct, $request->query->get('field_name'));

        return new Response($this->renderView('Form/display_form.html.twig', [
            'form' => $form->getForm()->createView(),
        ]));
    }

    /**
     * @Route("/{packageId}/execution/{operation}/request", name="admin_view_project_package_execution_operation_request", requirements={"packageId":"\d+","operation":".*"}, condition="request.isXmlHttpRequest()", methods={"POST"})
     *
     * @param Request $request
     * @param $operation
     *
     * @return JsonResponse
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function postExecutionRequestAction(Request $request, $operation)
    {
        $package = $this->getPackage($request);
        $this->setWsdl($package->getWsdlVersion()
            ->getWsdl())
            ->setWsdlVersion($package->getWsdlVersion())
            ->setWsdlPackage($package);
        $classInspector = $this->getPackageInspector($package);
        $form = $this->createExecutionForm($classInspector, $operation)->getForm();
        $form->handleRequest($request);
        /* @var AbstractSoapClientBase $service */
        try {
            $service = $this->gePackageCaller()->callOperation($package, $operation, $form->getData());

            return new JsonResponse([
                'lastXmlResponse' => trim($service->getLastResponse()),
                'lastXmlRequest' => trim($service->getLastRequest()),
                'lastHeadersResponse' => trim($service->getLastResponseHeaders()),
                'lastHeadersRequest' => trim($service->getLastRequestHeaders()),
            ]);
        } catch (InvalidArgumentException $e) {
            return new JsonResponse([
                'error' => $e->getTrace(),
                'errorMessage' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * @Route("/{packageId}/execution/{operation}", name="admin_view_project_package_execution_operation", requirements={"packageId":"\d+","operation":".*"}, methods={"GET"})
     *
     * @param Request $request
     * @param $operation
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     * @throws \ReflectionException
     */
    public function viewExecutionOperationAction(Request $request, $operation)
    {
        $package = $this->getPackage($request);
        $classInspector = $this->getPackageInspector($package);

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, '', '', [
            'tab' => 'execution',
            'operations' => $classInspector->getServicesOperations(),
            '_operation' => $operation,
            'form' => $this->createExecutionForm($classInspector, $operation)
                ->getForm()
                ->createView(),
        ]);
    }

    /**
     * @Route("/{packageId}/file/{fileName}/download", name="admin_download_project_package_file", requirements={"packageId":"\d+","fileName":".*"}, methods={"GET"})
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
        $packageFile = $this->getWsdlPackageFile()->setPackage($this->getPackage($request));
        $fileName = $request->attributes->get('fileName');

        return $this->sendDownload($packageFile->getFilePath($fileName));
    }

    /**
     * @Route("/{packageId}/file/{fileName}/raw", name="admin_view_raw_project_package_file", requirements={"packageId":"\d+","fileName":".*"}, methods={"GET"})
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
        $packageFile = $this->getWsdlPackageFile()->setPackage($this->getPackage($request));
        $fileName = $request->attributes->get('fileName');

        return $this->renderRaw($packageFile->getFilePath($fileName));
    }

    /**
     * @Route("/{packageId}/file/{fileName}", name="admin_view_project_package_file", requirements={"packageId":"\d+","fileName":".*"}, methods={"GET"})
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewFileAction(Request $request)
    {
        $package = $this->getPackage($request);

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, null, $request->attributes->get('fileName'));
    }

    /**
     * @Route("/{packageId}/options", name="admin_view_project_package_options", requirements={"packageId":"\d+"}, methods={"GET"})
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewOptionsAction(Request $request)
    {
        $package = $this->getPackage($request);

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, '', '', [
            'tab' => 'options',
        ]);
    }

    /**
     * @Route("/{packageId}", name="admin_view_project_package", requirements={"packageId":"\d+"}, methods={"GET"})
     *
     * @param Request $request
     *
     * @return Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewPackageAction(Request $request)
    {
        $package = $this->getPackage($request);

        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package);
    }

    /**
     * @param Inspector $inspector
     * @param string    $operation
     *
     * @return FormBuilder
     */
    protected function createExecutionForm(Inspector $inspector, $operation)
    {
        $form = null;
        if (!empty($operation)) {
            $parameters = $inspector->getServicesOperationParameters($operation);
            $soapHeaders = $inspector->getServicesOperationSoapHeaders($operation);
            if (count($parameters)) {
                $form = $this->createFormBuilder(null, [
                    'attr' => [
                        'class' => 'form-vertical',
                    ],
                    'translation_domain' => 'ProjectExecution',
                ]);
                /*
                 * Soap headers
                 */
                if (count($soapHeaders) > 0) {
                    $soapHeadersFieldsForm = $form->create('soapheaders', null, [
                        'compound' => true,
                        'translation_domain' => false,
                    ]);
                    foreach ($soapHeaders as $soapHeader) {
                        $this->addFieldsFromParameter($soapHeadersFieldsForm, $soapHeader, $soapHeader->getName());
                    }
                    $form->add($soapHeadersFieldsForm);
                }
                /**
                 * Soap parameters.
                 */
                $parametersFieldsForm = $form->create('parameters', null, [
                    'compound' => true,
                    'translation_domain' => false,
                ]);
                foreach ($parameters as $parameter) {
                    $this->addFieldsFromParameter($parametersFieldsForm, $parameter, $parameter->getName());
                }
                $form->add($parametersFieldsForm);
                /*
                 * Submit button
                 */
                $form->add('submit', SubmitType::class, [
                    'attr' => [
                        'class' => 'btn btn-primary pull-right',
                    ],
                    'label' => 'execution.submit',
                ]);
            }
        }

        return $form;
    }

    /**
     * @param FormBuilder             $form
     * @param AbstractGeneratedStruct $struct
     * @param string                  $baseFormName
     */
    protected function addFieldsFromParameter(FormBuilder $form, AbstractGeneratedStruct $struct, $baseFormName)
    {
        /*
         * form part fields to be generated
         */
        if (strpos($baseFormName, '[')) {
            $formBaseNameParts = explode('[', $baseFormName);
            $fieldsForm = null;
            foreach ($formBaseNameParts as $index => $formBaseNamePart) {
                // first item is form, this is the default first form level that we don't care
                if ($index > 0) {
                    if (isset($fieldsForm)) {
                        $form->add($fieldsForm);
                        $form = $fieldsForm;
                    }
                    $fieldsForm = $form->create(str_replace(']', '', $formBaseNamePart), null, [
                        'compound' => true,
                        'label_attr' => [
                            'class' => 'hidden',
                        ],
                        'csrf_protection' => false,
                        'translation_domain' => false,
                    ]);
                }
            }
            foreach ($struct->getProperties() as $property) {
                $this->structFieldGenerator->addStructToForm($fieldsForm, $property, $this);
            }
            $form->add($fieldsForm);
        } else {
            $this->structFieldGenerator->addStructToForm($form, $struct, $this);
        }
    }
}
