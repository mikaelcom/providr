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
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Entity\ProjectCreation;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use AppBundle\Generator\Options;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use AppBundle\Entity\PackageCreation;
use Symfony\Component\Form\FormBuilder;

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
    /**
     * @param Wsdl $wsdl
     * @param WsdlVersion $version
     * @param WsdlPackage $package
     * @param string $dirname
     * @param string $filename
     */
    protected function renderProject(Wsdl $wsdl, WsdlVersion $version = null, WsdlPackage $package = null, $dirname = '', $filename = '', array $args = array())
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
            'entityVersion' => $version,
            'entityPackage' => $package,
            'entityPackageFile' => $wsdlPackageFile,
            'dirname' => $dirname,
            'filename' => $filename,
            'file' => $file,
            'tab' => 'sources'
        ), $args));
    }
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
     * @param string $option
     * @return string
     */
    public static function getOptionField($option)
    {
        return ProjectCreation::getOptionField($option);
    }
    /**
     * @param WsdlPackageContainerAwareFile $packageFile
     * @param string $message
     * @return string
     */
    public function cleanExceptionMessage(WsdlPackageContainerAwareFile $packageFile, $message)
    {
        $message = str_replace($packageFile->getVersionDir($packageFile->getDir()) . '/', '', $message);
        return $message;
    }
}
