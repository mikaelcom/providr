<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormInterface;
use AppBundle\Entity\User;

/**
 * @Route("/admin/user/profile")
 */
class AdminUserProfileController extends AdminUserController
{
    /**
     * @Route("/", name="admin_user_profile")
     * @Method({"GET"})
     */
    public function viewUserProfileAction($profileForm = null, $passwordForm = null)
    {
        return $this->render('AppBundle:Admin:User/profile.html.twig', array(
            'profile_form' => $profileForm ? $profileForm->createView() : $this->getUpdateProfileForm()
                ->createView(),
            'password_form' => $passwordForm ? $passwordForm->createView() : $this->getUpdatePasswordForm()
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
            $this->addFlash('user', 'user.profile.updated');
            return $this->redirectToRoute('admin_user_profile');
        } else {
            return $this->viewUserProfileAction($form);
        }
    }
    /**
     * @Route("/updatepassword/", name="admin_user_profile_update_password")
     * @Method({"POST"})
     */
    public function updateUserProfilePasswordAction(Request $request)
    {
        return $this->render('AppBundle:Admin:User/profile.html.twig');
    }
    /**
     * @return FormInterface
     */
    protected function getUpdateProfileForm()
    {
        $user = $this->getUser();
        $form = $this->createFormBuilder($user, array(
            'csrf_protection' => true
        ))
            ->add('name', TextType::class, array(
            'required' => false
        ))
            ->add('optin', CheckboxType::class, array(
            'required' => false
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
            ->add('currentPassword', PasswordType::class)
            ->add('plainPassword', RepeatedType::class);
        return $form->getForm();
    }
}

