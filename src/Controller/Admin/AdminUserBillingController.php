<?php

namespace App\Controller\Admin;

use DateTime;
use Exception;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use App\Entity\User;
use App\Entity\UpgradePlan;
use App\Entity\Invoice;
use App\Payment\Exception\AbstractPaymentException;
use App\Payment\Exception\PayPalExpressChekoutAckErrorException;
use App\Payment\PayPal\PayPalPayment;

/**
 * @Route("/admin/user/billing")
 */
class AdminUserBillingController extends AdminUserController
{
    /**
     * @Route("", name="admin_user_billing", methods={"GET"})
     *
     * @param Request $request
     * @param null    $billingForm
     *
     * @return Response
     *
     * @throws Exception
     */
    public function viewUserBillingAction(Request $request, $billingForm = null)
    {
        return $this->render('Admin/User/billing.html.twig', [
            'billing_form' => $billingForm ? $billingForm : $this->getBillingForm()->createView(),
        ]);
    }

    /**
     * @Route("/update", name="admin_user_billing_update", methods={"POST"})
     *
     * @param Request $request
     *
     * @return RedirectResponse|Response
     *
     * @throws Exception
     */
    public function updateUserBillingAction(Request $request)
    {
        $form = $this->getBillingForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->persistAndFlush($form->getData());
            $this->addFlash('success', 'user.billing.updated');

            return $this->redirectToRoute('admin_user_billing');
        } else {
            $this->addFlash('error', 'user.billing.notupdated');

            return $this->viewUserBillingAction($request, $form);
        }
    }

    /**
     * @Route("/upgrade/{plan}", name="admin_user_billing_upgrade", requirements={"plan":"\d+"}, methods={"GET"})
     *
     * @param $plan
     * @param Request $request
     * @param null    $upragdeForm
     *
     * @return Response
     *
     * @throws Exception
     */
    public function viewUserBillingUpgradeAction($plan, Request $request, $upragdeForm = null)
    {
        return $this->render('Admin/User/billing_upgrade.html.twig', [
            'plan' => (int) $plan,
            'upgrade_form' => $upragdeForm ? $upragdeForm : $this->getUpgradeForm((int) $plan)->createView(),
            'methods' => $this->getParameter('payment.methods'),
            'periodicities' => $this->getParameter('payment.periodicities'),
            'periodicities_factor' => $this->getParameter('payment.periodicities_factor'),
        ]);
    }

    /**
     * @param string $periodicity
     *
     * @return DateTime
     *
     * @throws Exception
     */
    public function getNextPaymentDate($periodicity)
    {
        $periodicities = $this->getParameter('payment.periodicities');
        $periodicitiesFactor = $this->getParameter('payment.periodicities_factor');

        return new DateTime(sprintf('now + %s month', $periodicitiesFactor[array_search($periodicity, $periodicities)]));
    }

    /**
     * @param string $method
     *
     * @return string
     *
     * @throws \Twig\Error\Error
     */
    public function getPaymentForm($method)
    {
        return $this->getPaymentServiceForMethod($method)->getPaymentForm($this->getUser(), $this);
    }

    /**
     * @Route("/upgrade/{plan}/update", name="admin_user_billing_upgrade_update", requirements={"plan":"\d+"}, methods={"POST"})
     *
     * @param $plan
     * @param Request $request
     *
     * @return mixed|RedirectResponse|Response
     *
     * @throws Exception
     */
    public function updateUserBillingUpgradeAction($plan, Request $request)
    {
        $form = $this->getUpgradeForm((int) $plan);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UpgradePlan $upgradePlan */
            $upgradePlan = $form->getData();
            try {
                $upgradePlan->getUser()->renewPlanEndAt($upgradePlan->getBillingPeriodicity(), new DateTime());
                $response = $this->getPaymentServiceForMethod($upgradePlan->getBillingMethod())->proceedSubscription($upgradePlan);
                /*
                 * update user as data may have been updated
                 */
                $this->persistAndFlush($upgradePlan->getUser());
                /*
                 * Handle response
                 */
                if (true === $response) {
                    return $this->redirectToRoute('admin_user_billing_upgrade_succeeded', [
                        'plan' => (int) $plan,
                        'method' => $upgradePlan->getBillingMethod(),
                        'periodicity' => $upgradePlan->getBillingPeriodicity(),
                    ]);
                } elseif ($response instanceof Response) {
                    return $response;
                }

                return new Response($response);
            } catch (AbstractPaymentException $e) {
                $this->addFlash($e->getErrorKey(), $e->getErrorMessage());

                return $this->voidUserUpradePlan()->redirectToRoute('admin_user_billing_upgrade_failed', [
                    'plan' => (int) $plan,
                    'method' => $upgradePlan->getBillingMethod(),
                    'periodicity' => $upgradePlan->getBillingPeriodicity(),
                    'error' => $e->getErrorKey(),
                ]);
            }
        } else {
            $this->addFlash('error', 'user.billing.notupdated');

            return $this->viewUserBillingUpgradeAction($plan, $request, $form);
        }
    }

    /**
     * @Route("/upgrade/{plan}/method/{method}/periodicity/{periodicity}/success", name="admin_user_billing_upgrade_succeeded", requirements={"plan":"\d+","method":"[a-z]+","periodicity":"[a-z]*"}, methods={"GET"})
     *
     * @param $plan
     * @param $method
     * @param $periodicity
     *
     * @return Response
     *
     * @throws Exception
     */
    public function viewUserBillingUpgradeSucceededAction($plan, $method, $periodicity)
    {
        return $this->render('Admin/User/billing_upgrade_succeeded.html.twig', [
            'plan' => (int) $plan,
            'method' => $method,
            'periodicity' => $periodicity,
        ]);
    }

    /**
     * @Route("/upgrade/{plan}/method/{method}/periodicity/{periodicity}/error/{error}", name="admin_user_billing_upgrade_failed", requirements={"plan":"\d+","method":"[a-z]+","periodicity":"[a-z]*","error":"[a-zA-Z0-1_\-]+"}, methods={"GET"})
     *
     * @param string  $plan
     * @param string  $method
     * @param string  $periodicity
     * @param string  $error
     * @param Request $request
     *
     * @return Response
     *
     * @throws Exception
     */
    public function viewUserBillingUpgradeFailedAction($plan, $method, $periodicity, $error, Request $request)
    {
        return $this->render('Admin/User/billing_upgrade_failed.html.twig', [
            'plan' => (int) $plan,
            'method' => $method,
            'periodicity' => $periodicity,
            'error_messages' => $request->getSession()->getFlashBag()->get($error),
        ]);
    }

    /**
     * @Route("/upgrade/{plan}/method/{method}/periodicity/{periodicity}/confirmpaypalpayment", name="admin_user_billing_upgrade_confirmpaypalpayment", requirements={"plan":"\d+","method":"[a-z]+","periodicity":"[a-z]*"}, methods={"GET","POST"})
     *
     * @param $plan
     * @param $method
     * @param $periodicity
     * @param Request $request
     *
     * @return RedirectResponse|Response
     *
     * @throws PayPalExpressChekoutAckErrorException
     * @throws \App\Payment\Exception\PaymentException
     */
    public function viewConfirmPayPalPaymentAction($plan, $method, $periodicity, Request $request)
    {
        $errorMessages = [];
        /** @var PayPalPayment $paymentService */
        $paymentService = $this->getPaymentServiceForMethod($method);
        $token = $request->get('token');
        $payerId = $request->get('PayerID');
        /** @var User $user */
        $user = $this->getUser();
        $upgradePlan = new UpgradePlan();
        $upgradePlan->setBillingMethod($method)->setBillingPeriodicity($periodicity)->setBillingPlan($plan)->setUser($user);
        try {
            // store user paypal id, set payment token
            if (!empty($token) && !empty($payerId)) {
                // update user PayPal customer id
                $user->setPayPalCustomerId($payerId);
                // create invoice associated to this token
                // upgrade plan, amount is multipled by 100 as we only store 6055 for 60.552
                $invoice = new Invoice();
                $invoice->setAmount((int) $upgradePlan->getAmount() * 100)
                    ->setPaymentMethod($method)
                    ->setPayPalToken($token)
                    ->setPlan($user->getPlanValue($plan))
                    ->setTitle($upgradePlan->getDescription())
                    ->setUser($user);
                $this->persistAndFlush([
                    $user,
                    $invoice,
                ]);
                $upgradePlan->setPaymentToken($token);
            }
            // create form
            $form = $this->getConfirmPayPalForm($upgradePlan);
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {
                /** @var UpgradePlan $upgradePlan */
                $upgradePlan = $form->getData();
                $upgradePlan->setUser($user);
                $paymentService->confirmExpressCheckoutDetails($upgradePlan);
                // update user
                $this->persistAndFlush($user);

                return $this->redirectToRoute('admin_user_billing_upgrade_succeeded', [
                    'plan' => (int) $plan,
                    'method' => $method,
                    'periodicity' => $periodicity,
                ]);
            }

            return $this->render('Admin/User/billing_upgrade_confirm_paypal_payment.html.twig', [
                'plan' => (int) $plan,
                'method' => $method,
                'periodicity' => $periodicity,
                'form' => $form->createView(),
            ]);
        } catch (PayPalExpressChekoutAckErrorException $e) {
            if ($e->mustRedirectToPayPal()) {
                return new RedirectResponse($paymentService->getExpressCheckoutDetails($token));
            }
            $errorMessages[] = $e->getErrorMessage();
        } catch (AbstractPaymentException $e) {
            $errorMessages[] = $e->getErrorMessage();
        } catch (Exception $e) {
            $errorMessages[] = $e->getMessage();
        }

        return $this->voidUserUpradePlan()->render('Admin/User/billing_upgrade_failed.html.twig', [
            'plan' => (int) $plan,
            'method' => $method,
            'periodicity' => $periodicity,
            'error_messages' => $errorMessages,
        ]);
    }

    /**
     * @Route("/upgrade/{plan}/method/{method}/periodicity/{periodicity}/cancelpaypalpayment", name="admin_user_billing_upgrade_cancelpaypalpayment", requirements={"plan":"\d+","method":"[a-z]+","periodicity":"[a-z]*"}, methods={"GET"})
     *
     * @param $plan
     * @param $method
     * @param $periodicity
     *
     * @return Response
     *
     * @throws Exception
     */
    public function viewCancelPayPalPaymentAction($plan, $method, $periodicity)
    {
        return $this->voidUserUpradePlan()->render('Admin/User/billing_upgrade_canceled_paypal_payment.html.twig', [
            'plan' => (int) $plan,
            'method' => $method,
            'periodicity' => $periodicity,
        ]);
    }

    /**
     * @return FormInterface
     */
    protected function getBillingForm()
    {
        $user = $this->getUser();
        $form = $this->createFormBuilder($user, [
            'csrf_protection' => true,
            'translation_domain' => 'UserBilling',
        ])
            ->add('billingAddress', TextType::class, [
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_address.required',
            'label_format' => 'billing.address.label',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
            ],
        ])
            ->add('billingZip', TextType::class, [
            'label_format' => 'billing.zip.label',
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_zip.required',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
            ],
        ])
            ->add('billingCity', TextType::class, [
            'label_format' => 'billing.city.label',
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_city.required',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
            ],
        ])
            ->add('billingCountry', CountryType::class, [
            'label_format' => 'billing.country.label',
            'error_bubbling' => true,
            'invalid_message' => 'error.billing_country.required',
            'label_attr' => [
                'class' => 'col-sm-2 control-label',
            ],
            'attr' => [
                'class' => 'form-control',
            ],
        ]);

        return $form->getForm();
    }

    /**
     * @param int $plan
     *
     * @return FormInterface
     */
    protected function getUpgradeForm($plan)
    {
        $upgradePlan = new UpgradePlan();
        $upgradePlan->setBillingPlan($plan)->setUser($this->getUser());
        $form = $this->createFormBuilder($upgradePlan, [
            'csrf_protection' => true,
            'translation_domain' => 'UserBilling',
        ])->add('paymentToken', HiddenType::class)->add('billingPlan', HiddenType::class, [
            'data' => $plan,
        ]);
        if ($upgradePlan->isFree()) {
            $upgradePlan->setBillingMethod($upgradePlan->getUser()->getBillingMethod())->setBillingPeriodicity(null);
            $form->add('billingMethod', HiddenType::class)->add('billingPeriodicity', HiddenType::class);
        } else {
            $form->add('billingMethod', ChoiceType::class, [
                'error_bubbling' => true,
                'invalid_message' => 'error.billing_method.required',
                'label_format' => 'billing.method.label',
                'label_attr' => [
                    'class' => 'col-xs-4 control-label text-left',
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
                'choices' => $this->getParameter('payment.methods'),
                'choice_label' => function ($choice) {
                    return sprintf('billing.method.%s', $choice);
                },
            ])->add('billingPeriodicity', ChoiceType::class, [
                'error_bubbling' => true,
                'invalid_message' => 'error.billing_periodicity.required',
                'label_format' => 'billing.periodicity.label',
                'attr' => [
                    'class' => 'form-control',
                ],
                'choices' => $this->getParameter('payment.periodicities'),
                'choice_label' => function ($choice) {
                    return sprintf('billing.periodicity.%s', $choice);
                },
            ]);
        }

        return $form->getForm();
    }

    /**
     * @param UpgradePlan $plan
     *
     * @return FormInterface
     */
    protected function getConfirmPayPalForm(UpgradePlan $plan)
    {
        $form = $this->createFormBuilder($plan, [
            'csrf_protection' => true,
            'translation_domain' => 'UserBilling',
        ])
            ->add('paymentToken', HiddenType::class)
            ->add('billingPlan', HiddenType::class)
            ->add('billingMethod', HiddenType::class)
            ->add('billingPeriodicity', HiddenType::class);

        return $form->getForm();
    }

    /**
     * Return to plan user had.
     *
     * @return AdminUserBillingController
     */
    protected function voidUserUpradePlan()
    {
        /** @var User $user */
        $user = $this->getUser();
        $plan = $user->getBillingPlan();
        switch ($plan) {
            case User::PLAN_PUBLIC:
                $revertToPlan = User::PLAN_PRIVATE;
                break;
            case User::PLAN_PRIVATE:
                $revertToPlan = User::PLAN_PUBLIC;
                break;
        }
        $this->persistAndFlush($user->setBillingPlan($revertToPlan)
            ->setBillingMethod(null)
            ->setBillingPeriodicity(null)
            ->setBillingPlanEndAt(null));

        return $this;
    }
}
