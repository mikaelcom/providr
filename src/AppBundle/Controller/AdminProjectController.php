<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Validator\Constraints\NotBlank;
use AppBundle\Generator\Options;
use AppBundle\Entity\ProjectCreation;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\WsdlPackage;

/**
 * @Route("/admin/projects")
 */
class AdminProjectController extends AdminController
{
    /**
     * @Route("/", name="admin_projects")
     * @Method({"GET"})
     */
    public function projectsAction()
    {
        return $this->render('AppBundle:Admin:Project/projects.html.twig');
    }
    /**
     * @Route("/{id}", name="admin_view_project", requirements={"id":"\d+"})
     * @Method({"GET"})
     */
    public function viewProjectAction(Request $request)
    {
        $wsdl = $this->getWsdlRepository()->findOneByIdAndUser($request->attributes->get('id'), $this->getUser());
        $version = $wsdl->getLastVersion();
        $package = $version->getLastPackage();
        return $this->renderProject($wsdl, $version, $package);
    }
    /**
     * @Route("/{id}/versions/{versionId}", name="admin_view_project_version", requirements={"id":"\d+","versionId":"\d+"})
     * @Method({"GET"})
     */
    public function viewProjectVersionAction(Request $request)
    {
        $version = $this->getWsdlVersionRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $this->getUser());
        $wsdl = $version->getWsdl();
        $package = $version->getLastPackage();
        return $this->renderProject($wsdl, $version, $package);
    }
    /**
     * @Route("/{id}/versions/{versionId}/packages/{packageId}", name="admin_view_project_package", requirements={"id":"\d+","versionId":"\d+","packageId":"\d+"})
     * @Method({"GET"})
     */
    public function viewProjectPackageAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package);
    }
    /**
     * @Route("/{id}/versions/{versionId}/packages/{packageId}/dir/{dirName}", name="admin_view_project_package_directory", requirements={"id":"\d+","versionId":"\d+","packageId":"\d+","dirName":".*"})
     * @Method({"GET"})
     */
    public function viewProjectDirectoryAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, $request->attributes->get('dirName'));
    }
    /**
     * @Route("/{id}/versions/{versionId}/packages/{packageId}/file/{fileName}/download", name="admin_download_project_package_file", requirements={"id":"\d+","versionId":"\d+","packageId":"\d+","fileName":".*"})
     * @Method({"GET"})
     */
    public function downloadProjectFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        $packageFile = $this->getWsdlPackageFile()->setPackage($package);
        $fileName = $request->attributes->get('fileName');
        return $this->sendDownload($packageFile->getFilePath($fileName));
    }
    /**
     * @Route("/{id}/versions/{versionId}/packages/{packageId}/file/{fileName}/raw", name="admin_view_raw_project_package_file", requirements={"id":"\d+","versionId":"\d+","packageId":"\d+","fileName":".*"})
     * @Method({"GET"})
     */
    public function viewRawProjectFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        $packageFile = $this->getWsdlPackageFile()->setPackage($package);
        $fileName = $request->attributes->get('fileName');
        return $this->renderRaw($packageFile->getFilePath($fileName));
    }
    /**
     * @Route("/{id}/versions/{versionId}/packages/{packageId}/file/{fileName}", name="admin_view_project_package_file", requirements={"id":"\d+","versionId":"\d+","packageId":"\d+","fileName":".*"})
     * @Method({"GET"})
     */
    public function viewProjectFileAction(Request $request)
    {
        $package = $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->get('id'), $request->attributes->get('versionId'), $request->attributes->get('packageId'), $this->getUser());
        return $this->renderProject($package->getWsdlVersion()
            ->getWsdl(), $package->getWsdlVersion(), $package, null, $request->attributes->get('fileName'));
    }
    /**
     * @param Wsdl $wsdl
     * @param WsdlVersion $version
     * @param WsdlPackage $package
     * @param string $dirname
     * @param string $filename
     */
    protected function renderProject(Wsdl $wsdl, WsdlVersion $version, WsdlPackage $package, $dirname = '', $filename = '')
    {
        $wsdlPackageFile = $this->getWsdlPackageFile()->setPackage($package);
        return $this->render('AppBundle:Admin:Project/view_project.html.twig', array(
            'entity' => $wsdl,
            'entityVersion' => $version,
            'entityPackage' => $package,
            'entityPackageFile' => $wsdlPackageFile,
            'dirname' => $dirname,
            'filename' => $filename,
            'file' => empty($filename) ? null : $wsdlPackageFile->getFile($wsdlPackageFile->getFilePath($filename))
        ));
    }
    /**
     * @Route("/{id}/edit/", name="admin_edit_project", requirements={"id":"\d+"})
     * @Method({"GET","POST"})
     */
    public function editProjectAction()
    {
        return $this->render('AppBundle:Admin:Project/edit_project.html.twig');
    }
    /**
     * @Route("/new/", name="admin_new_project")
     * @Method({"GET","POST"})
     */
    public function newProjectAction(Request $request)
    {
        $form = $this->getNewProjectForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $projectCreation = $form->getData();
            if ($projectCreation instanceof ProjectCreation) {
                /**
                 * Upload file
                 */
                if (!empty($projectCreation->file)) {
                    /** @var \Symfony\Component\HttpFoundation\File\UploadedFile $file */
                    $file = $projectCreation->file;
                    $fileName = sprintf('%s.%s', md5(uniqid()), $file->getClientOriginalExtension());
                    $file->move($this->getParameter('upload_directory'), $fileName);
                    $projectCreation->file = realpath(sprintf('%s/%s', $this->getParameter('upload_directory'), $fileName));
                }
                $wsdl = $projectCreation->hydrateWsdl()->setUser($this->getUser());
                // Wsdl
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdl);
                // Wsdl Version
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdlVersion = $wsdl->hydrateWsdlVersion());
                // Wsdl Package
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdlVersion->hydrateWsdlPackage());
                $em->flush();
            }
            return $this->redirectToRoute('admin_projects');
        }
        return $this->render('AppBundle:Admin:Project/new_project.html.twig', array(
            'form' => $form->createView(),
            'options' => ProjectCreation::getAllowedOptions(),
            'data' => $form->getData()
        ));
    }
    /**
     * @return FormInterface
     */
    protected function getNewProjectForm()
    {
        $project = new ProjectCreation();
        $form = $this->createFormBuilder($project, array(
            'csrf_protection' => true
        ))
            ->add('name', TextType::class, array(
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'project.name'
        ))
            ->add('updateDetection', CheckboxType::class, array(
            'required' => false,
            'error_bubbling' => true
        ))
            ->add('uri', TextType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.uri'
        ))
            ->add('content', TextareaType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.content'
        ))
            ->add('file', FileType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.file'
        ));
        /**
         * Dynamic fields
         */
        foreach (ProjectCreation::getAllowedOptions() as $option => $config) {
            $type = TextType::class;
            $attributes = array(
                'error_bubbling' => true,
                'attr' => array(
                    'class' => 'form-control'
                ),
                'required' => ProjectCreation::isRequired($option),
                'invalid_message' => sprintf('project.%s', $option),
                'data' => $config['default'],
                'translation_domain' => 'GeneratorOptions'
            );
            if ($option === Options::ADD_COMMENTS) {
                $type = TextareaType::class;
                $attributes['data'] = '';
                $attributes['attr']['class'] .= ' editor codemirror';
                $attributes['attr']['data-mode'] = 'text/x-yaml';
            } elseif (is_array($config['values'])) {
                $type = ChoiceType::class;
                $choices = array();
                foreach ($config['values'] as $value) {
                    $choices[sprintf('%s.option.%s.label', $option, $value)] = $value;
                }
                $attributes['choices'] = $choices;
                $attributes['placeholder'] = false;
                $attributes['choice_attr'] = function ($val, $key, $index) use ($option) {
                    return array(
                        'title' => sprintf('%s.option.%s.tooltip', $option, $val)
                    );
                };
            } else {
                $attributes['attr']['placeholder'] = sprintf('%s.placeholder', $option);
            }
            $form->add(self::getOptionField($option), $type, $attributes);
        }
        return $form->getForm();
    }
    /**
     * @param string $option
     * @return string
     */
    public static function getOptionField($option)
    {
        return ProjectCreation::getOptionField($option);
    }
}

