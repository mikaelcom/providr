<?php

namespace AppBundle\Controller\Admin;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\User;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use AppBundle\Entity\UpgradePlan;
use Symfony\Component\HttpFoundation\Response;
use AppBundle\Payment\Exception\AbstractPaymentException;
use AppBundle\Payment\PayPal\PayPalPayment;

/**
 * @Route("/admin/user/billing")
 */
class AdminUserBillingController extends AdminUserController
{
    /**
     * @Route("", name="admin_user_billing")
     * @Method({"GET"})
     */
    public function viewUserBillingAction(Request $request, $billingForm = null)
    {
        return $this->render('AppBundle:Admin:User/billing.html.twig', array(
            'billing_form' => $billingForm ? $billingForm : $this->getBillingForm()->createView(),
        ));
    }
    /**
     * @Route("/update", name="admin_user_billing_update")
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
            return $this->viewUserBillingAction($request, $form);
        }
    }
    /**
     * @Route("/upgrade/{plan}", name="admin_user_billing_upgrade", requirements={"plan":"\d+"})
     * @Method({"GET"})
     */
    public function viewUserBillingUpgradeAction($plan, Request $request, $upragdeForm = null)
    {
        return $this->render('AppBundle:Admin:User/billing_upgrade.html.twig', array(
            'plan' => (int) $plan,
            'upgrade_form' => $upragdeForm ? $upragdeForm : $this->getUpgradeForm($plan)->createView(),
            'methods' => $this->getParameter('payment.methods'),
            'periodicities' => $this->getParameter('payment.periodicities'),
            'periodicities_factor' => $this->getParameter('payment.periodicities_factor'),
        ));
    }
    /**
     * @param string $periodicity
     * @return \DateTime
     */
    public function getNextPaymentDate($periodicity)
    {
        $periodicities = $this->getParameter('payment.periodicities');
        $periodicitiesFactor = $this->getParameter('payment.periodicities_factor');
        return new \DateTime(sprintf('today + %s month', $periodicitiesFactor[array_search($periodicity, $periodicities)]));
    }
    /**
     * @param string $method
     * @return string
     */
    public function getPaymentForm($method)
    {
        return $this->getPaymentServiceForMethod($method)->getPaymentForm($this->getUser(), $this);
    }
    /**
     * @Route("/upgrade/{plan}/update", name="admin_user_billing_upgrade_update", requirements={"plan":"\d+"})
     * @Method({"POST"})
     */
    public function updateUserBillingUpgradeAction($plan, Request $request)
    {
        $form = $this->getUpgradeForm($plan);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UpgradePlan $upgradePlan */
            $upgradePlan = $form->getData();
            /** @var User $user */
            $user = $this->getUser();
            $upgradePlan->setUser($user);
            try {
                $response = $this->getPaymentServiceForMethod($upgradePlan->getBillingMethod())->proceedSubscription($upgradePlan);
                /**
                 * update user as data may have been updated
                 */
                $em = $this->getDoctrine()->getManager();
                $em->persist($upgradePlan->getUser());
                $em->flush();
                /**
                 * Handle response
                 */
                if ($response === true) {
                    return $this->redirectToRoute('admin_user_billing_upgrade_succeeded', array(
                        'plan' => $plan,
                        'method' => $upgradePlan->getBillingMethod(),
                        'periodicity' => $upgradePlan->getBillingPeriodicity(),
                    ));
                } elseif ($response instanceof Response) {
                    return $response;
                }
                return new Response($response);
            } catch (AbstractPaymentException $e) {
                $this->addFlash($e->getErrorKey(), $e->getErrorMessage());
                return $this->redirectToRoute('admin_user_billing_upgrade_failed', array(
                    'plan' => $plan,
                    'method' => $upgradePlan->getBillingMethod(),
                    'periodicity' => $upgradePlan->getBillingPeriodicity(),
                    'error' => $e->getErrorKey(),
                ));
            }
        } else {
            $this->addFlash('error', 'user.billing.notupdated');
            return $this->viewUserBillingUpgradeAction($plan, $request, $form);
        }
    }
    /**
     * @Route("/upgrade/{plan}/method/{method}/periodicity/{periodicity}/success", name="admin_user_billing_upgrade_succeeded", requirements={"plan":"\d+","method":"[a-z]+","periodicity":"[a-z]+"})
     * @Method({"GET"})
     */
    public function viewUserBillingUpgradeSucceededAction($plan, $method, $periodicity)
    {
        return $this->render('AppBundle:Admin:User/billing_upgrade_succeeded.html.twig', array(
            'plan' => $plan,
            'method' => $method,
            'periodicity' => $periodicity,
        ));
    }
    /**
     * @Route("/upgrade/{plan}/method/{method}/periodicity/{periodicity}/error/{error}", name="admin_user_billing_upgrade_failed", requirements={"plan":"\d+","method":"[a-z]+","periodicity":"[a-z]+","error":"[a-zA-Z0-1_\-]+"})
     * @Method({"GET"})
     * @param string $plan
     * @param string $method
     * @param string $periodicity
     * @param string $error
     * @param Request $request
     */
    public function viewUserBillingUpgradeFailedAction($plan, $method, $periodicity, $error, Request $request)
    {
        return $this->render('AppBundle:Admin:User/billing_upgrade_failed.html.twig', array(
            'plan' => $plan,
            'method' => $method,
            'periodicity' => $periodicity,
            'error_messages' => $request->getSession()->getFlashBag()->get($error),
        ));
    }
    /**
     * @Route("/upgrade/{plan}/method/{method}/periodicity/{periodicity}/confirmpaypalpayment", name="admin_user_billing_upgrade_confirmpaypalpayment", requirements={"plan":"\d+","method":"[a-z]+","periodicity":"[a-z]+"})
     * @Method({"GET"})
     */
    public function viewConfirmPayPalPaymentAction($plan, $method, $periodicity, Request $request)
    {
        $token = $request->get('token');
        $errorMessage = '';
        try {
            if (!empty($token)) {
                /** @var PayPalPayment $paymentService */
                $paymentService = $this->getPaymentServiceForMethod($method);
                return $this->render('AppBundle:Admin:User/billing_upgrade_confirmpaypalpayment.html.twig', array(
                    'plan' => $plan,
                    'method' => $method,
                    'periodicity' => $periodicity,
                    'details' => $paymentService->getExpressCheckoutDetailsForBillingAgreement($token),
                ));
            } else {
                throw new \Exception(sprintf('Token is missing, please go back'));
            }
        } catch (AbstractPaymentException $e) {
            $errorMessage = $e->getErrorMessage();
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
        }
        return $this->render('AppBundle:Admin:User/billing_upgrade_failed.html.twig', array(
            'plan' => $plan,
            'method' => $method,
            'periodicity' => $periodicity,
            'error_message' => $errorMessage,
            'details' => $paymentService->getExpressCheckoutDetailsForBillingAgreement($token),
        ));
    }
    /**
     * @Route("/upgrade/{plan}/method/{method}/periodicity/{periodicity}/cancelpaypalpayment", name="admin_user_billing_upgrade_cancelpaypalpayment", requirements={"plan":"\d+","method":"[a-z]+","periodicity":"[a-z]+"})
     * @Method({"GET"})
     */
    public function viewCancelPayPalPaymentAction($plan, $method, $periodicity)
    {
        /** @var User $user */
        $user = $this->getUser();
        $user->setBillingPlan(User::PLAN_PUBLIC)->setBillingMethod(null)->setBillingPeriodicity(null);
        $em = $this->getDoctrine()->getManager();
        $em->persist($user);
        $em->flush();
        return $this->render('AppBundle:Admin:User/billing_upgrade_cancelpaypalpayment.html.twig', array(
            'plan' => $plan,
            'method' => $method,
            'periodicity' => $periodicity,
        ));
    }
    /**
     * @return \Symfony\Component\Form\FormInterface
     */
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
    protected function getUpgradeForm($plan)
    {
        $form = $this->createFormBuilder(new UpgradePlan(), array(
            'csrf_protection' => true,
            'translation_domain' => 'UserBilling',
        ))
            ->add('paymentToken', HiddenType::class)
            ->add('billingPlan', HiddenType::class, array(
            'data' => $plan,
        ))
            ->add('billingMethod', ChoiceType::class, array(
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_method.required',
            'label_format' => 'billing.method.label',
            'label_attr' => array(
                'class' => 'col-sm-2 control-label',
            ),
            'attr' => array(
                'class' => 'form-control',
            ),
            'choices' => $this->getParameter('payment.methods'),
            'choice_label' => function ($choice) {
                return sprintf('billing.method.%s', $choice);
            },
        ))
            ->add('billingPeriodicity', ChoiceType::class, array(
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_periodicity.required',
            'label_format' => 'billing.periodicity.label',
            'label_attr' => array(
                'class' => 'col-sm-2 control-label',
            ),
            'attr' => array(
                'class' => 'form-control',
            ),
            'choices' => $this->getParameter('payment.periodicities'),
            'choice_label' => function ($choice) {
                return sprintf('billing.periodicity.%s', $choice);
            },
        ));
        return $form->getForm();
    }
}
