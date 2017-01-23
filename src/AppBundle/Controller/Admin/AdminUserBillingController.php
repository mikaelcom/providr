<?php

namespace AppBundle\Controller\Admin;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\User;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;

/**
 * @Route("/admin/user/billing")
 */
class AdminUserBillingController extends AdminUserController
{
    /**
     * @Route("", name="admin_user_billing")
     * @Method({"GET"})
     */
    public function viewUserBillingAction($billingForm = null, Request $request)
    {
        return $this->render('AppBundle:Admin:User/billing.html.twig', array(
            'billing_form' => $billingForm ? $billingForm : $this->getBillingForm()->createView(),
        ));
    }
    /**
     * @Route("/update/", name="admin_user_billing_update")
     * @Method({"POST"})
     */
    public function updateUserBillingAction(Request $request)
    {
        $form = $this->getBillingForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($form->getData());
            $em->flush();
            $this->addFlash('success', 'user.billing.updated');
            return $this->redirectToRoute('admin_user_billing');
        } else {
            $this->addFlash('error', 'user.billing.notupdated');
            return $this->viewUserBillingAction($form);
        }
    }
    /**
     * @Route("/upgrade/{plan}", name="admin_user_billing_upgrade", requirements={"plan":"\d+"})
     * @Method({"GET"})
     */
    public function viewUserBillingUpgradeAction($plan, $billingForm = null, Request $request)
    {
        return $this->render('AppBundle:Admin:User/billing_upgrade.html.twig', array(
            'plan' => (int) $plan,
        ));
    }
    protected function getBillingForm()
    {
        $user = $this->getUser();
        $form = $this->createFormBuilder($user, array(
            'csrf_protection' => true,
            'translation_domain' => 'UserBilling',
        ))
            ->add('billingAddress', TextType::class, array(
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_address.required',
            'label_format' => 'billing.address.label',
            'label_attr' => array(
                'class' => 'col-sm-2 control-label',
            ),
            'attr' => array(
                'class' => 'form-control',
            ),
        ))
            ->add('billingZip', TextType::class, array(
            'label_format' => 'billing.zip.label',
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_zip.required',
            'label_attr' => array(
                'class' => 'col-sm-2 control-label',
            ),
            'attr' => array(
                'class' => 'form-control',
            ),
        ))
            ->add('billingCity', TextType::class, array(
            'label_format' => 'billing.city.label',
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_city.required',
            'label_attr' => array(
                'class' => 'col-sm-2 control-label',
            ),
            'attr' => array(
                'class' => 'form-control',
            ),
        ))
            ->add('billingCountry', CountryType::class, array(
            'label_format' => 'billing.country.label',
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_country.required',
            'label_attr' => array(
                'class' => 'col-sm-2 control-label',
            ),
            'attr' => array(
                'class' => 'form-control',
            ),
        ));
        return $form->getForm();
    }
}
