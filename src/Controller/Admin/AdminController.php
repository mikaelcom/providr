<?php

namespace App\Controller\Admin;

use App\File\WsdlPackageContainerAwareFile;
use App\Entity\Wsdl;
use App\Entity\WsdlVersion;
use App\Entity\WsdlPackage;
use App\Entity\ProjectCreation;
use App\Entity\DeleteEntity;
use App\Entity\PackageCreation;
use App\Generator\Options;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilder;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\HttpFoundation\Request;

class AdminController extends AbstractAdminController
{
    /**
     * @param FormBuilder $form
     * @param WsdlVersion $version
     * @param Wsdl        $wsdl
     */
    protected function addOptionsToForm(FormBuilder $form, WsdlVersion $version = null, Wsdl $wsdl = null)
    {
        /*
         * Dynamic fields
         */
        foreach (PackageCreation::getAllowedOptions() as $option => $config) {
            $type = TextType::class;
            $attributes = [
                'error_bubbling' => true,
                'attr' => [
                    'class' => 'form-control',
                ],
                'required' => ProjectCreation::isRequired($option),
                'invalid_message' => sprintf('project.%s', $option),
                'data' => $config['default'],
                'translation_domain' => 'GeneratorOptions',
            ];
            if (Options::ADD_COMMENTS === $option) {
                $type = TextareaType::class;
                $attributes['data'] = '';
                $attributes['attr']['class'] .= ' editor codemirror';
                $attributes['attr']['data-mode'] = 'text/x-yaml';
                $attributes['attr']['help'] = sprintf('%s.help', $option);
            } elseif (is_array($config['values'])) {
                $type = ChoiceType::class;
                $choices = [];
                foreach ($config['values'] as $value) {
                    $choices[sprintf('%s.option.%s.label', $option, $value)] = $value;
                }
                $attributes['choices'] = $choices;
                $attributes['placeholder'] = false;
                $attributes['choice_attr'] = function ($val, $key, $index) use ($option) {
                    return [
                        'title' => sprintf('%s.option.%s.tooltip', $option, $val),
                    ];
                };
            } else {
                $attributes['attr']['placeholder'] = sprintf('%s.placeholder', $option);
            }
            /*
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
     * @param string                        $message
     *
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function cleanExceptionMessage(WsdlPackageContainerAwareFile $packageFile, $message)
    {
        $message = str_replace($packageFile->getVersionDir().'/', '', $message);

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
     * Default upper ID.
     *
     * @return string
     */
    public static function getUpperID()
    {
        return 'wrapper';
    }

    public function getUserId()
    {
        /** @var App\Entity\User $user */
        $user = $this->getUser();

        return $user->getId();
    }

    public function getUserName()
    {
        /** @var App\Entity\User $user */
        $user = $this->getUser();

        return $user->getUsername();
    }

    public function getUserEmail()
    {
        /** @var App\Entity\User $user */
        $user = $this->getUser();

        return $user->getEmail();
    }

    public function getUserOptin()
    {
        /** @var App\Entity\User $user */
        $user = $this->getUser();

        return $user->getOptin();
    }

    public function getUserFullName()
    {
        /** @var App\Entity\User $user */
        $user = $this->getUser();

        return ucwords($user->getFullName());
    }

    public function getUserShortName()
    {
        /** @var App\Entity\User $user */
        $user = $this->getUser();

        return substr($user->getFullName(), 0, 1);
    }

    public function getProjects()
    {
        /** @var App\Entity\User $user */
        $user = $this->getUser();

        return $user->getWsdls();
    }

    /**
     * @param Request $request
     * @param int     $id
     * @param string  $action
     *
     * @return FormInterface
     */
    protected function getDeleteForm(Request $request, $id, $action = '')
    {
        $form = $this->createFormBuilder(new DeleteEntity($id), [
            'csrf_protection' => true,
            'action' => $action,
            'method' => 'delete',
            'attr' => [
                'id' => sprintf('delete_entity_%s', $id),
            ],
        ])->add('id', HiddenType::class, [
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'entity.delete',
        ]);

        return $form->getForm()->handleRequest($request);
    }

    /**
     * @param string $option
     *
     * @return string
     */
    public static function getOptionField($option)
    {
        return ProjectCreation::getOptionField($option);
    }

    /**
     * @param Request     $request
     * @param Wsdl        $wsdl
     * @param WsdlVersion $version
     * @param WsdlPackage $package
     * @param string      $dirname
     * @param string      $filename
     * @param array       $args
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    protected function renderProject(Request $request, Wsdl $wsdl, WsdlVersion $version = null, WsdlPackage $package = null, $dirname = '', $filename = '', array $args = [])
    {
        $this->canAccessPrivateProject($wsdl, true);
        $entityDeleteForm = $entityVersionDeleteForm = $entityPackageDeleteForm = null;
        if ($wsdl->canBeDeleted()) {
            $entityDeleteForm = $this->getDeleteForm($request, $wsdl->getId(), $this->getUrl('delete_project', [
                'id' => $wsdl->getId(),
            ]))->createView();
        }
        if ($version && $version->canBeDeleted()) {
            $entityVersionDeleteForm = $version ? $this->getDeleteForm($request, $version->getId(), $this->getUrl('delete_project_version', [
                'id' => $wsdl->getId(),
                'versionId' => $version->getId(),
            ]))->createView() : null;
        }
        if ($package && $package->canBeDeleted()) {
            $entityPackageDeleteForm = $package ? $this->getDeleteForm($request, $package->getId(), $this->getUrl('delete_project_package', [
                'id' => $wsdl->getId(),
                'versionId' => $version->getId(),
                'packageId' => $package->getId(),
            ]))->createView() : null;
        }

        return parent::renderProject($request, $wsdl, $version, $package, $dirname, $filename, array_merge([
            'entityDeleteForm' => $entityDeleteForm,
            'entityVersionDeleteForm' => $entityVersionDeleteForm,
            'entityPackageDeleteForm' => $entityPackageDeleteForm,
            'tab' => 'sources',
        ], $args));
    }

    /**
     * @param Request $request
     * @param int     $id
     *
     * @return bool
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
