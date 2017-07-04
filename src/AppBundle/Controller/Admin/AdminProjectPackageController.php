<?php

namespace AppBundle\Controller\Admin;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Form\FormBuilder;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\VarDumper\Dumper\HtmlDumper;
use Symfony\Component\VarDumper\Cloner\VarCloner;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\PackageCreation;
use AppBundle\ClassInspector\Inspector;
use AppBundle\ClassInspector\Operation;
use AppBundle\ClassInspector\Parameter;
use AppBundle\ClassInspector\AbstractGeneratedStruct;
use AppBundle\ClassInspector\Struct;
use AppBundle\ClassInspector\StructArray;
use AppBundle\ClassInspector\StructEnum;
use AppBundle\Form\Field\StructType;
use AppBundle\Form\Field\StructAbstractType;
use AppBundle\ClassInspector\Property;
use AppBundle\Form\StructFieldGenerator;

/**
 * @Route("/admin/project/{id}/version/{versionId}/package", requirements={"id":"\d+","versionId":"\d+"})
 */
class AdminProjectPackageController extends AdminController
{
    /**
     * @Route("/{packageId}/delete", name="admin_delete_project_package", requirements={"packageId":"\d+"})
     * @Method({"DELETE"})
     */
    public function deleteAction(Request $request)
    {
        if ($this->validateDeleteForm($request, $request->attributes->getInt('packageId'))) {
            $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
            if ($package->canBeDeleted()) {
                $this->getWsdlPackageRepository()->markAsToBeDeleted($package->getId());
            }
            return $this->redirectToRoute('admin_view_project_version', array(
                'id' => $request->attributes->getInt('id'),
                'versionId' => $request->attributes->getInt('versionId')
            ));
        }
    }
    /**
     * @Route("/{packageId}/download", name="admin_download_project_package", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function downloadPackageAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        return $this->sendDownload($this->getWsdlPackageFile()->setPackage($package)->getZipPath());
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
            'invalid_message' => 'project.name',
            'data' => $version->displayName()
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
        $version = $this->getWsdlVersionRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $this->getUser());
        $form = $this->getNewProjectPackageForm($version);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $packageCreation = $form->getData();
            if ($packageCreation instanceof PackageCreation) {
                // Wsdl Package
                $this->persistAndFlush($packageCreation->hydrateWsdlPackage($version));
            }
            return $this->redirectToRoute('admin_view_project_version', array(
                'id' => $request->attributes->getInt('id'),
                'versionId' => $request->attributes->getInt('versionId')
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
                'id' => $request->attributes->getInt('id'),
                'versionId' => $request->attributes->getInt('versionId'),
                'packageId' => $request->attributes->getInt('packageId')
            ), Response::HTTP_MOVED_PERMANENTLY);
        }
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, $dirName);
    }
    /**
     * @Route("/{packageId}/documentation", name="admin_view_project_package_documentation", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewDocumentationAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, '', '', array(
            'tab' => 'documentation'
        ));
    }
    /**
     * @Route("/{packageId}/execution", name="admin_view_project_package_execution", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewExecutionAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        $packageFile = $this->getWsdlPackageFile()->getPackageFile($package);
        $classInspector = new Inspector($packageFile);
        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, '', '', array(
            'tab' => 'execution',
            'operations' => $classInspector->getServicesOperations(),
            '_operation' => $request->query->get('operation'),
            'form' => $packageFile->loadVendorAutoloadFile() && $request->query->get('operation') ? $this->createExecutionForm($classInspector, $request->query->get('operation'))
                ->getForm()
                ->createView() : null
        ));
    }
    /**
     * @Route("/{packageId}/execution/formpart", name="admin_view_project_package_execution_formpart", requirements={"packageId":"\d+"}), condition="request.isXmlHttpRequest()")
     * @Method({"GET"})
     */
    public function viewExecutionFormPartAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        $this->setWsdl($package->getWsdlVersion()
            ->getWsdl())
            ->setWsdlVersion($package->getWsdlVersion())
            ->setWsdlPackage($package);
        $packageFile = $this->getWsdlPackageFile()->getPackageFile($package);
        $classInspector = new Inspector($packageFile);
        $form = $this->createFormBuilder(null, array(
            'csrf_protection' => false
        ));
        $structType = str_replace('$', '\\', $request->query->get('struct_type'));
        $structClass = $classInspector->getStructClass($structType);
        if (!$structClass->getFileName()) {
            $structClass = $classInspector->getArrayClass($structType);
            if (!$structClass->getFileName()) {
                $struct = new StructEnum($classInspector, $structClass);
            } else {
                $struct = new StructArray($classInspector, $structClass);
            }
        } else {
            $struct = new Struct($classInspector, $structClass);
        }
        $this->addFieldsFromParameter($form, $struct, $request->query->get('field_name'));
        return new Response($this->renderView('AppBundle:Form:display_form.html.twig', array(
            'form' => $form->getForm()->createView()
        )));
    }
    /**
     * @Route("/{packageId}/execution", name="admin_post_project_package_execution", requirements={"packageId":"\d+"})
     * @Method({"POST"})
     */
    public function postExecutionAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        $packageFile = $this->getWsdlPackageFile()->getPackageFile($package);
        $packageFile->loadVendorAutoloadFile();
        $classInspector = new Inspector($packageFile);
        $form = $this->createExecutionForm($classInspector, $request->query->get('operation'))->getForm();
        $form->handleRequest($request);
        $cloner = new VarCloner();
        $data = $cloner->cloneVar($form->getData());
        $htmlDumper = new HtmlDumper();
        $htmlDumper->dump($data, null, [
            'maxDepth' => 100
        ]);
        $state = $this->mapDataToStructs($classInspector, $request->query->get('operation'), $form->getData()['parameters']);
        $data = $cloner->cloneVar($state);
        $htmlDumper->dump($data, null, [
            'maxDepth' => 100
        ]);
        return new Response();
    }
    /**
     * @Route("/{packageId}/file/{fileName}/download", name="admin_download_project_package_file", requirements={"packageId":"\d+","fileName":".*"})
     * @Method({"GET"})
     */
    public function downloadFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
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
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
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
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, null, $request->attributes->get('fileName'));
    }
    /**
     * @Route("/{packageId}/options", name="admin_view_project_package_options", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewOptionsAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package, '', '', array(
            'tab' => 'options'
        ));
    }
    /**
     * @Route("/{packageId}", name="admin_view_project_package", requirements={"packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewPackageAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser());
        return $this->renderProject($request, $package->getWsdlVersion()->getWsdl(), $package->getWsdlVersion(), $package);
    }
    /**
     * @param Inspector $inspector
     * @param string $operation
     * @return FormBuilder
     */
    protected function createExecutionForm(Inspector $inspector, $operation)
    {
        $form = null;
        if (!empty($operation)) {
            $parameters = $inspector->getServicesOperationParameters($operation);
            if (count($parameters)) {
                $form = $this->createFormBuilder(null, array(
                    'attr' => array(
                        'class' => 'form-vertical'
                    ),
                    'translation_domain' => 'ProjectExecution'
                ));
                foreach ($parameters as $parameter) {
                    $this->addFieldsFromParameter($form, $parameter);
                }
                $form->add('submit', SubmitType::class, array(
                    'attr' => array(
                        'class' => 'btn btn-primary pull-right'
                    ),
                    'label' => 'execution.submit'
                ));
            }
        }
        return $form;
    }
    /**
     * @param FormBuilder $form
     * @param AbstractGeneratedStruct $struct
     * @param string $baseFormName
     */
    protected function addFieldsFromParameter(FormBuilder $form, AbstractGeneratedStruct $struct, $baseFormName = 'parameters')
    {
        /** @var StructFieldGenerator $structFieldGenerator */
        $structFieldGenerator = $this->get('providr.struct_field_generator');
        /**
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
                    $fieldsForm = $form->create(str_replace(']', '', $formBaseNamePart), null, array(
                        'compound' => true,
                        'label_attr' => array(
                            'class' => 'hidden'
                        ),
                        'csrf_protection' => false
                    ));
                }
            }
                foreach ($struct->getProperties() as $property) {
//                     $fieldType = null;
//                     $fieldOptions = self::getDefaultFieldOptions($property);
//                     if (stripos($property->getType(), '[]') !== false) {
//                         $type = str_replace('[]', '', $property->getType());
//                         $fieldType = CollectionType::class;
//                         unset($fieldOptions['attr']['placeholder'], $fieldOptions['attr']['title']);
//                         $fieldOptions['allow_add'] = true;
//                         $fieldOptions['attr']['data-duplicable-field'] = 1;
//                         $fieldOptions['entry_options'] = array(
//                             'attr' => array(
//                                 'placeholder' => $type,
//                                 'title' => $type
//                             )
//                         );
//                         $fieldOptions['label_attr'] = array(
//                             'class' => 'hidden'
//                         );
//                         if ($property->isValueAnEnumerationValue()) {
//                             $fieldOptions['entry_type'] = ChoiceType::class;
//                             $fieldOptions['entry_options']['choices'] = $property->getUsedEnumerationValues();
//                         } elseif ($property->isStructClass() || $property->isArrayClass()) {
//                             $fieldOptions['entry_type'] = StructType::class;
//                             $fieldOptions['entry_options']['struct_type'] = $type;
//                             $fieldOptions['entry_options']['_ctrl'] = $this;
//                             $fieldOptions['entry_options']['struct_file'] = $property->getFileName();
//                             if ($property->isAbstractClass()) {
//                                 $fieldOptions['entry_type'] = StructAbstractType::class;
//                                 $fieldOptions['entry_options']['choices'] = $property->getChildrenClasses(true);
//                             }
//                         }
//                     } elseif ($property->isStructClass() || $property->isArrayClass()) {
//                         $fieldOptions['_ctrl'] = $this;
//                         $fieldOptions['struct_type'] = $property->getType();
//                         $fieldOptions['struct_file'] = $property->getFileName();
//                         $fieldType = StructType::class;
//                         if ($property->isAbstractClass()) {
//                             $fieldType = StructAbstractType::class;
//                             $fieldOptions['choices'] = $property->getChildrenClasses(true);
//                         }
//                     } elseif ($property->isValueAnEnumerationValue()) {
//                         $fieldType = ChoiceType::class;
//                         $fieldOptions['choices'] = $property->getUsedEnumerationValues();
//                     }
                    $structFieldGenerator->addStructToForm($fieldsForm, $property, $this);
                    //$fieldsForm->add($property->getName(), $fieldType, $fieldOptions);
            }
            $form->add($fieldsForm);
        } else {
            $fieldsForm = $form->create($baseFormName, null, array(
                'compound' => true
            ));
            $structFieldGenerator->addStructToForm($fieldsForm, $struct, $this);
//             $fieldOptions = self::getDefaultFieldOptions($struct);
//             $fieldOptions['_ctrl'] = $this;
//             $fieldOptions['struct_type'] = $struct->getType();
//             $fieldOptions['struct_file'] = $struct->getFileName();
//             $fieldType = StructType::class;
//             if ($struct->isAbstractClass()) {
//                 $fieldType = StructAbstractType::class;
//                 $fieldOptions['choices'] = $struct->getChildrenClasses(true);
//             }
//             $fieldsForm->add($struct->getName(), $fieldType, $fieldOptions);
            $form->add($fieldsForm);
        }
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @return string[]
     */
    private function getDefaultFieldOptions(AbstractGeneratedStruct $struct)
    {
        return array(
            'attr' => array(
                'placeholder' => $struct->getType(),
                'title' => $struct->getType()
            ),
            'label' => $struct->getName(),
            'required' => $struct->isRequired(),
            'error_bubbling' => true,
            'data' => $struct->getDefaultValue(),
        );
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @param mixed $parameters
     * @return object|mixed
     */
    private function mapDataToStructs(Inspector $inspector, $operation, $parameters, AbstractGeneratedStruct $struct = null, $populateStructArray = false)
    {
        $properties = [];
        if ($struct instanceof AbstractGeneratedStruct) {
            $properties = $struct->getProperties();
        } elseif (!empty($operation)) {
            $properties = $inspector->getServicesOperation($operation)->getParameters();
        }
        if (is_array($parameters)) {
            $stateValues = array();
            if (array_key_exists('__CLASS__', $parameters)) {
                $className = $parameters['__CLASS__'];
                if (!empty($className)) {
                    unset($parameters['__CLASS__']);
                    $class = $inspector->getStructClass($className);
                    if (!$class) {
                        $class = new StructArray($inspector, $inspector->getArrayClass($className));
                    } else {
                        $class = new Struct($inspector, $class);
                    }
                    return $this->mapDataToStructs($inspector, null, $parameters, $class);
                }
                return null;
            } else {
                $isArrayOfValues = $struct && $struct->isArrayOfValues() && !$populateStructArray;
                foreach ($parameters as $index => $parameter) {
                    if ($isArrayOfValues) {
                        $stateValues[] = $this->mapDataToStructs($inspector, null, $parameter, $struct, true);
                    } else {
                        $stateValues[$index] = $this->mapDataToStructs($inspector, null, $parameter, $properties[$index]);
                    }
                }
                if($isArrayOfValues) {
                    return $stateValues;
                }
            }
            return $struct ? $struct->getInstanceFromStateValues($stateValues) : $stateValues;
        } elseif (is_scalar($parameters)) {
            if ($struct instanceof Property && $struct->isValueAnEnumerationValue() && empty($parameters)) {
                $parameters = null;
            }
            return $parameters;
        }
    }
}
