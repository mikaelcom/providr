<?php
namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use AppBundle\Repository\WsdlRepository;
use AppBundle\Repository\WsdlVersionRepository;
use AppBundle\Repository\WsdlPackageRepository;
use AppBundle\File\WsdlPackageContainerAwareFile;
use AppBundle\File\WsdlVersionContainerAwareFile;
use AppBundle\File\WsdlContainerAwareFile;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Entity\ProjectCreation;
use AppBundle\Entity\DeleteEntity;
use AppBundle\Entity\PackageCreation;
use AppBundle\Generator\Options;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilder;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\HttpFoundation\Request;

class AdminController extends Controller
{
    use Traits\Controller;
    /**
     * @param FormInterface $form
     * @param WsdlVersion $version
     * @param Wsdl $wsdl
     */
    protected function addOptionsToForm(FormBuilder $form, WsdlVersion $version = null, Wsdl $wsdl = null)
    {
        /**
         * Dynamic fields
         */
        foreach (PackageCreation::getAllowedOptions() as $option => $config) {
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
                $attributes['attr']['help'] = sprintf('%s.help', $option);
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
            /**
             * set values with defined options from Version
             */
            if ($version instanceof WsdlVersion) {
                $attributes['data'] = $version->getOptionValue($option);
            } elseif ($wsdl instanceof Wsdl) {
                $attributes['data'] = $wsdl->getOptionValue($option);
            }
            $form->add(self::getOptionField($option), $type, $attributes);
        }
    }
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
        return true;
    }
    public function displaySearch()
    {
        return false;
    }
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
    /**
     * @param int $id
     * @param string $action
     * @return \Symfony\Component\Form\FormInterface
     */
    protected function getDeleteForm(Request $request, $id, $action = '')
    {
        $form = $this->createFormBuilder(new DeleteEntity($id), array(
            'csrf_protection' => true,
            'action' => $action,
            'method' => 'delete',
            'attr' => array(
                'id' => sprintf('delete_entity_%s', $id)
            )
        ))->add('id', HiddenType::class, array(
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'entity.delete'
        ));
        return $form->getForm()->handleRequest($request);
    }
    /**
     * @param string $option
     * @return string
     */
    public static function getOptionField($option)
    {
        return ProjectCreation::getOptionField($option);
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
        return $this->render('AppBundle:Admin:Project/view_project.html.twig', array_merge(array(
            'entity' => $wsdl,
            'entityDeleteForm' => $this->getDeleteForm($request, $wsdl->getId(), $this->generateUrl('admin_delete_project', array(
                'id' => $wsdl->getId()
            )))
                ->createView(),
            'entityVersion' => $version,
            'entityVersionDeleteForm' => $version ? $this->getDeleteForm($request, $version->getId(), $this->generateUrl('admin_delete_project_version', array(
                'id' => $wsdl->getId(),
                'versionId' => $version->getId()
            )))
                ->createView() : null,
            'entityPackage' => $package,
            'entityPackageDeleteForm' => $package ? $this->getDeleteForm($request, $package->getId(), $this->generateUrl('admin_delete_project_package', array(
                'id' => $wsdl->getId(),
                'versionId' => $version->getId(),
                'packageId' => $package->getId()
            )))
                ->createView() : null,
            'entityPackageFile' => $wsdlPackageFile,
            'dirname' => $dirname,
            'filename' => $filename,
            'file' => $file,
            'tab' => 'sources'
        ), $args));
    }
    /**
     * @param Request $request
     * @param int $id
     * @return boolean
     */
    protected function validateDeleteForm(Request $request, $id)
    {
        $form = $this->getDeleteForm($request, $id);
        if ($form->isSubmitted() && $form->isValid()) {
            $deleteEntity = $form->getData();
            if ($deleteEntity instanceof DeleteEntity) {
                return (int) $deleteEntity->id === (int) $id;
            }
        }
        return false;
    }
}
