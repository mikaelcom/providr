<?php

namespace App\Controller\Admin;

use Doctrine\Common\Persistence\ManagerRegistry;
use FOS\UserBundle\Doctrine\UserManager;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Security\Core\Validator\Constraints\UserPassword;
use Symfony\Component\Form\Extension\Core\Type\EmailType;

/**
 * @Route("/admin/user/profile")
 */
class AdminUserProfileController extends AdminUserController
{
    protected $userManager;

    public function __construct(
        UserManager $userManager,
        RequestStack $stack,
        ManagerRegistry $registry
    ) {
        parent::__construct(null, null, null, null, null, null, null, null, null, null, $registry);
        $this->userManager = $userManager;
        $this->stack = $stack;
    }

    /**
     * @Route("", name="admin_user_profile", methods={"GET"})
     *
     * @param null    $profileForm
     * @param null    $passwordForm
     * @param null    $deleteForm
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function viewUserProfileAction($profileForm = null, $passwordForm = null, $deleteForm = null, Request $request)
    {
        return $this->render('Admin/User/profile.html.twig', [
            'profile_form' => $profileForm ? $profileForm->createView() : $this->getUpdateProfileForm()->createView(),
            'password_form' => $passwordForm ? $passwordForm->createView() : $this->getUpdatePasswordForm()->createView(),
            'delete_form' => $deleteForm ? $deleteForm->createView() : $this->getDeleteForm($request)->createView(),
        ]);
    }

    /**
     * @Route("/update/", name="admin_user_profile_update", methods={"POST"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function updateUserProfileAction(Request $request)
    {
        $form = $this->getUpdateProfileForm(true);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->persistAndFlush($form->getData());
            $this->addFlash('success', 'user.profile.updated');

            return $this->redirectToRoute('admin_user_profile');
        } else {
            $this->addFlash('error', 'user.profile.notupdated');

            return $this->viewUserProfileAction($form, null, null, $request);
        }
    }

    /**
     * @Route("/updatepassword/", name="admin_user_profile_update_password", methods={"POST"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function updateUserProfilePasswordAction(Request $request)
    {
        $form = $this->getUpdatePasswordForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user = $form->getData();
            /*
             * Update user.
             */
            $this->userManager->updateUser($user);
            /*
             * persist
             */
            $this->persistAndFlush($user);
            $this->addFlash('success', 'user.profile.updated');

            return $this->redirectToRoute('admin_user_profile');
        } else {
            $this->addFlash('error', 'user.profile.notupdated');

            return $this->viewUserProfileAction(null, $form, null, $request);
        }
    }

    /**
     * @Route("/delete/", name="admin_user_profile_delete", methods={"POST"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function deleteUserProfileAction(Request $request)
    {
        $form = $this->getDeleteForm($request, 'delete_user');
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user = $form->getData();
            /*
             * Delete user
             */
            $user->setEnabled(false);
            /*
             * persist
             */
            $this->persistAndFlush($user);
            $this->addFlash('success', 'user.profile.deleted');

            return $this->redirectToRoute('fos_user_security_logout');
        } else {
            $this->addFlash('error', 'user.profile.notdeleted');

            return $this->viewUserProfileAction(null, null, $form, $request);
        }
    }

    /**
     * @param bool $onSave
     *
     * @return FormInterface
     */
    protected function getUpdateProfileForm($onSave = false)
    {
        $form = $this->createFormBuilder($this->getUser(), [
            'csrf_protection' => true,
            'translation_domain' => 'User',
        ])
            ->add('email', EmailType::class, [
            'required' => false,
            'error_bubbling' => true,
            'label_format' => 'profile.email.label',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
            ],
        ])
            ->add('name', TextType::class, [
            'required' => false,
            'error_bubbling' => true,
            'label_format' => 'profile.name.label',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
            ],
        ])
            ->add('optin', CheckboxType::class, [
            'required' => false,
            'error_bubbling' => true,
            'label_format' => 'profile.optin.label',
            'label_attr' => [
                'class' => 'ontrol-label',
            ],
        ]);
        if (!$onSave) {
            $form->add('username', TextType::class, [
                'required' => false,
                'label_format' => 'profile.username.label',
                'label_attr' => [
                    'class' => 'col-sm-2 control-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                    'disabled' => 'disabled',
                    'readonly' => 'readonly',
                ],
            ]);
        }

        return $form->getForm();
    }

    /**
     * @return FormInterface
     */
    protected function getUpdatePasswordForm()
    {
        $user = $this->getUser();
        $form = $this->createFormBuilder($user, [
            'csrf_protection' => true,
            'translation_domain' => 'User',
        ])->add('currentPassword', PasswordType::class, [
            'constraints' => new UserPassword(),
            'error_bubbling' => true,
            'invalid_message' => 'error.current_password.mismatch',
            'label_format' => 'password.current_password.label',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
                'autocomplete' => 'off',
            ],
        ])->add('plainPassword', RepeatedType::class, [
            'type' => PasswordType::class,
            'error_bubbling' => true,
            'invalid_message' => 'error.repeated_password.mismatch',
            'first_options' => [
                'label_format' => 'password.new_password.label',
                'label_attr' => [
                    'class' => 'col-sm-2 control-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ],
            ],
            'second_options' => [
                'label_format' => 'password.confirm_password.label',
                'label_attr' => [
                    'class' => 'col-sm-2 control-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ],
            ],
        ]);

        return $form->getForm();
    }

    protected function getDeleteForm(Request $request, $id = '', $action = '')
    {
        $user = $this->getUser();
        $form = $this->createFormBuilder($user, [
            'csrf_protection' => true,
            'translation_domain' => 'User',
        ])->add('currentPassword', PasswordType::class, [
            'constraints' => new UserPassword(),
            'error_bubbling' => true,
            'invalid_message' => 'error.current_password.mismatch',
            'label_format' => 'delete.current_password.label',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
                'autocomplete' => 'off',
            ],
        ]);

        return $form->getForm();
    }
}
