<?php

namespace App\Controller\Admin;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Validator\Constraints\NotBlank;
use App\Entity\ProjectCreation;
use App\Entity\Wsdl;
use App\Entity\PackageCreation;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use App\Entity\User;

/**
 * @Route("/admin/project")
 */
class AdminProjectController extends AdminController
{
    /**
     * @Route("/{id}/delete", name="admin_delete_project", requirements={"id":"\d+"}, methods={"DELETE"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function deleteAction(Request $request)
    {
        if ($this->validateDeleteForm($request, $request->attributes->getInt('id'))) {
            $wsdl = $this->getProject($request);
            if ($wsdl->canBeDeleted()) {
                $this->getWsdlRepository()->markAsToBeDeleted($wsdl->getId());
            }

            return $this->redirectToRoute('admin_projects');
        }
    }

    /**
     * @return FormInterface
     */
    protected function getNewProjectForm()
    {
        /** @var User $user */
        $user = $this->getUser();
        $form = $this->createFormBuilder(new ProjectCreation(), [
            'csrf_protection' => true,
            'translation_domain' => 'Project',
        ])
            ->add('name', TextType::class, [
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'project.name',
            'label_format' => 'project.name.label',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
                'placeholder' => 'project.name.placeholder',
                'pattern' => '^[a-zA-Z0-9_\-]+$',
                'maxlength' => 100,
            ],
        ])
            ->add('mode', ChoiceType::class, [
            'error_bubbling' => true,
            'invalid_message' => 'project.mode',
            'label_format' => 'project.mode.label',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
            ],
            'choices' => Wsdl::getAvailableModes(),
            'choice_label' => function ($choice) {
                return sprintf('project.mode.%s.label', $choice);
            },
            'choice_attr' => function ($val) use ($user) {
                return [
                    'data-can-create' => (string) $user->canCreateProjectInMode($val) ? 1 : 0,
                ];
            },
        ])
            ->add('updateDetection', CheckboxType::class, [
            'required' => false,
            'error_bubbling' => true,
        ])
            ->add('uri', TextType::class, [
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.uri',
            'label_format' => 'project.uri.label',
            'attr' => [
                'class' => 'form-control url newProject requireFromGroup-1-newProject',
                'placeholder' => 'project.uri.placeholder',
            ],
        ])
            ->add('content', TextareaType::class, [
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.content',
            'label_format' => 'project.content.label',
            'attr' => [
                'class' => 'form-control editor codemirror newProject requireFromGroup-1-newProject',
                'placeholder' => 'project.content.placeholder',
                'data-mode' => 'application/xml',
            ],
        ])
            ->add('file', FileType::class, [
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.file',
            'label_format' => 'project.file.label',
            'attr' => [
                'class' => 'form-control newProject requireFromGroup-1-newProject',
            ],
        ]);
        $this->addOptionsToForm($form);

        return $form->getForm();
    }

    /**
     * @param string|int $mode
     *
     * @return string
     */
    public function getLinkForProjectInMode($mode)
    {
        $url = '';
        switch ((int) $mode) {
            case Wsdl::MODE_PRIVATE:
                $url = $this->getUrl('user_billing');
                break;
        }

        return $url;
    }

    /**
     * @Route("/new/", name="admin_new_project", methods={"GET","POST"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function newAction(Request $request)
    {
        $form = $this->getNewProjectForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $projectCreation = $form->getData();
            if ($projectCreation instanceof ProjectCreation) {
                /*
                 * Upload file
                 */
                if (!empty($projectCreation->file)) {
                    /** @var UploadedFile $file */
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
                $em->persist($wsdlVersion = $wsdl->hydrateWsdlVersion());
                // Wsdl Package
                $em->persist($wsdlVersion->hydrateWsdlPackage());
                $em->flush();
            }

            return $this->redirectToRoute('admin_view_project', [
                'id' => $wsdl->getId(),
            ]);
        }

        return $this->render('Admin/Project/new_project.html.twig', [
            'form' => $form->createView(),
            'options' => PackageCreation::getAllowedOptions(),
            'data' => $form->getData(),
        ]);
    }

    /**
     * @Route("", name="admin_projects", methods={"GET"})
     */
    public function viewProjectsAction()
    {
        return $this->render('Admin/Project/projects.html.twig');
    }

    /**
     * @Route("/{id}", name="admin_view_project", requirements={"id":"\d+"}, methods={"GET"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewAction(Request $request)
    {
        $wsdl = $this->getProject($request);
        $version = $wsdl->getLastVersion();
        $package = $version ? $version->getLastPackage() : null;

        return $this->renderProject($request, $wsdl, $version, $package);
    }
}
