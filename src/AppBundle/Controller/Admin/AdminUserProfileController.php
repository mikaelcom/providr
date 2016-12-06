<?php
namespace AppBundle\Controller\Admin;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormInterface;
use AppBundle\Entity\User;
use Symfony\Component\Security\Core\Validator\Constraints\UserPassword;
use Symfony\Component\Form\Extension\Core\Type\EmailType;

/**
 * @Route("/admin/user/profile")
 */
class AdminUserProfileController extends AdminUserController
{
    /**
     * @Route("/", name="admin_user_profile")
     * @Method({"GET"})
     */
    public function viewUserProfileAction($profileForm = null, $passwordForm = null, $deleteForm = null, Request $request)
    {
        return $this->render('AppBundle:Admin:User/profile.html.twig', array(
            'profile_form' => $profileForm ? $profileForm->createView() : $this->getUpdateProfileForm()
                ->createView(),
            'password_form' => $passwordForm ? $passwordForm->createView() : $this->getUpdatePasswordForm()
                ->createView(),
            'delete_form' => $deleteForm ? $deleteForm->createView() : $this->getDeleteForm($request, 'delete_user')
                ->createView()
        ));
    }
    /**
     * @Route("/update/", name="admin_user_profile_update")
     * @Method({"POST"})
     */
    public function updateUserProfileAction(Request $request)
    {
        $form = $this->getUpdateProfileForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($form->getData());
            $em->flush();
            $this->addFlash('success', 'user.profile.updated');
            return $this->redirectToRoute('admin_user_profile');
        } else {
            $this->addFlash('error', 'user.profile.notupdated');
            return $this->viewUserProfileAction($form);
        }
    }
    /**
     * @Route("/updatepassword/", name="admin_user_profile_update_password")
     * @Method({"POST"})
     */
    public function updateUserProfilePasswordAction(Request $request)
    {
        $form = $this->getUpdatePasswordForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user = $form->getData();
            /**
             * Update user
             */
            $userManager = $this->get('fos_user.user_manager');
            $userManager->updateUser($user);
            /**
             * persist
             */
            $em = $this->getDoctrine()->getManager();
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'user.profile.updated');
            return $this->redirectToRoute('admin_user_profile');
        } else {
            $this->addFlash('error', 'user.profile.notupdated');
            return $this->viewUserProfileAction(null, $form);
        }
    }
    /**
     * @Route("/delete/", name="admin_user_profile_delete")
     * @Method({"POST"})
     */
    public function deleteUserProfileAction(Request $request)
    {
        $form = $this->getDeleteForm($request, 'delete_user');
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user = $form->getData();
            /**
             * Delete user
             */
            $user->setEnabled(false);
            /**
             * persist
             */
            $em = $this->getDoctrine()->getManager();
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'user.profile.deleted');
            return $this->redirectToRoute('fos_user_security_logout');
        } else {
            $this->addFlash('error', 'user.profile.notdeleted');
            return $this->viewUserProfileAction(null, null, $form, $request);
        }
    }
    /**
     * @return FormInterface
     */
    protected function getUpdateProfileForm()
    {
        $form = $this->createFormBuilder($this->getUser(), array(
            'csrf_protection' => true
        ))
            ->add('email', EmailType::class, array(
            'required' => false,
            'error_bubbling' => true
        ))
            ->add('name', TextType::class, array(
            'required' => false,
            'error_bubbling' => true
        ))
            ->add('optin', CheckboxType::class, array(
            'required' => false,
            'error_bubbling' => true
        ));
        return $form->getForm();
    }
    /**
     * @return FormInterface
     */
    protected function getUpdatePasswordForm()
    {
        $user = $this->getUser();
        $form = $this->createFormBuilder($user, array(
            'csrf_protection' => true
        ))
            ->add('currentPassword', PasswordType::class, array(
            'constraints' => new UserPassword(),
            'error_bubbling' => true,
            'invalid_message' => 'error.current_password.mismatch'
        ))
            ->add('plainPassword', RepeatedType::class, array(
            'type' => PasswordType::class,
            'error_bubbling' => true,
            'invalid_message' => 'error.repeated_password.mismatch'
        ));
        return $form->getForm();
    }
    /**
     * @return FormInterface
     */
    protected function getDeleteForm(Request $request, $id, $action = '')
    {
        $user = $this->getUser();
        $form = $this->createFormBuilder($user, array(
            'csrf_protection' => true
        ))->add('currentPassword', PasswordType::class, array(
            'constraints' => new UserPassword(),
            'error_bubbling' => true,
            'invalid_message' => 'error.current_password.mismatch'
        ));
        return $form->getForm();
    }
}
