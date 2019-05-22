<?php

namespace App\Payment\PayPal;

use App\Payment\AbstractPayment;
use App\Entity\UpgradePlan;
use App\Payment\Exception\PaymentException;
use App\Payment\Exception\PayPalExpressChekoutAckErrorException;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Router;
use PayPal\StructType\SetExpressCheckoutResponseType;
use PayPal\StructType\SetExpressCheckoutRequestDetailsType;
use PayPal\StructType\PaymentDetailsType;
use PayPal\StructType\BasicAmountType;
use PayPal\StructType\BillingAgreementDetailsType;
use PayPal\StructType\GetExpressCheckoutDetailsResponseType;
use PayPal\StructType\CreateRecurringPaymentsProfileResponseType;
use PayPal\StructType\DoExpressCheckoutPaymentResponseType;
use PayPal\EnumType\PaymentActionCodeType;
use PayPal\EnumType\CurrencyCodeType;
use PayPal\EnumType\LandingPageType;
use PayPal\EnumType\AckCodeType;
use PayPal\EnumType\BillingCodeType;
use PayPal\EnumType\MerchantPullPaymentCodeType;
use App\Event\Payment\PayPalEvent;
use PayPal\StructType\ManageRecurringPaymentsProfileStatusResponseType;

class PayPalPayment extends AbstractPayment
{
    /**
     * @param string $token
     *
     * @throws PayPalExpressChekoutAckErrorException
     * @throws PaymentException
     *
     * @return GetExpressCheckoutDetailsResponseType
     */
    public function getExpressCheckoutDetails($token)
    {
        // main vars
        $get = $this->getManager()->getGetCaller();
        $req = $this->getManager()->getGetExpressCheckoutRequest($token);
        // send request
        $result = $get->GetExpressCheckoutDetails($req);
        $this->getManager()->logSoap($get, 'GetExpressCheckoutDetails');
        if ($result instanceof GetExpressCheckoutDetailsResponseType) {
            if (AckCodeType::VALUE_FAILURE === $result->getAck() || AckCodeType::VALUE_FAILURE_WITH_WARNING === $result->getAck()) {
                throw new PayPalExpressChekoutAckErrorException($result->getErrors());
            } else {
                return $result;
            }
        } else {
            throw new PaymentException($get->getLastErrorForMethod(sprintf('%s::%s', get_class($get), 'GetExpressCheckoutDetails'))->getMessage());
        }
    }

    /**
     * Called after customer confirmed on providr.IO, back from PayPal login/billing agreement, when the customer accepts the plan.
     *
     * @param UpgradePlan $plan
     *
     * @return PayPalPayment
     *
     * @throws PayPalExpressChekoutAckErrorException
     * @throws PaymentException
     */
    public function confirmExpressCheckoutDetails(UpgradePlan $plan)
    {
        // main vars
        $details = $this->getExpressCheckoutDetails($plan->getPaymentToken());
        /** @var PaymentDetailsType $paymentDetails */
        $do = $this->getManager()->getDoCaller();
        $req = $this->getManager()->getDoExpressCheckoutPaymentRequest($details, $plan);
        // send request
        $result = $do->DoExpressCheckoutPayment($req);
        $this->getManager()->logSoap($do, 'DoExpressCheckoutPayment');
        if ($result instanceof DoExpressCheckoutPaymentResponseType) {
            if (AckCodeType::VALUE_FAILURE === $result->getAck() || AckCodeType::VALUE_FAILURE_WITH_WARNING === $result->getAck()) {
                throw new PayPalExpressChekoutAckErrorException($result->getErrors());
            } else {
                $this->createRecurringPaymentsProfile($details, $plan);
            }
        } else {
            throw new PaymentException($do->getLastErrorForMethod(sprintf('%s::%s', get_class($do), 'DoExpressCheckoutPayment'))->getMessage());
        }

        return $this;
    }

    /**
     * @param GetExpressCheckoutDetailsResponseType $details
     * @param UpgradePlan                           $plan
     *
     * @throws PayPalExpressChekoutAckErrorException
     * @throws PaymentException
     *
     * @return PayPalPayment
     */
    private function createRecurringPaymentsProfile(GetExpressCheckoutDetailsResponseType $details, UpgradePlan $plan)
    {
        // main vars
        $create = $this->getManager()->getCreateCaller();
        $req = $this->getManager()->getCreateRecurringPaymentsProfileRequest($details, $plan);
        // send request
        $result = $create->CreateRecurringPaymentsProfile($req);
        $this->getManager()->logSoap($create, 'CreateRecurringPaymentsProfile');
        if ($result instanceof CreateRecurringPaymentsProfileResponseType) {
            if (AckCodeType::VALUE_FAILURE === $result->getAck() || AckCodeType::VALUE_FAILURE_WITH_WARNING === $result->getAck()) {
                throw new PayPalExpressChekoutAckErrorException($result->getErrors());
            }
            $plan->getUser()->setBillingPlanToken($result->getCreateRecurringPaymentsProfileResponseDetails()->getProfileID());
        } else {
            throw new PaymentException($create->getLastErrorForMethod(sprintf('%s::%s', get_class($create), 'CreateRecurringPaymentsProfile'))->getMessage());
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Payment\AbstractPayment::getPaymentFormTpl()
     */
    protected function getPaymentFormTpl()
    {
        return 'Payment/PayPal/login_with_paypal.html.twig';
    }

    /**
     * Called when customer confirms it wants to upgrade and pay with PayPal
     * {@inheritdoc}
     *
     * @see App\Payment\AbstractPayment::proceedSubscriptionUsingUpgradePlan()
     */
    protected function proceedSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan)
    {
        // main vars
        $set = $this->getManager()->getSetCaller();
        $req = $this->getManager()->getSetExpressCheckoutRequest();
        $request = $req->getSetExpressCheckoutRequest();
        $params = [
            'method' => $upgradePlan->getBillingMethod(),
            'periodicity' => $upgradePlan->getBillingPeriodicity(),
            'plan' => $upgradePlan->getBillingPlan(),
        ];
        $cancelUrl = $this->getManager()->getRouting()->generate('admin_user_billing_upgrade_cancelpaypalpayment', $params, Router::ABSOLUTE_URL);
        $returnUrl = $this->getManager()->getRouting()->generate('admin_user_billing_upgrade_confirmpaypalpayment', $params, Router::ABSOLUTE_URL);
        // configure checkout
        $details = new SetExpressCheckoutRequestDetailsType();
        $paymentDetails = new PaymentDetailsType();
        $paymentDetails->setItemTotal(new BasicAmountType(CurrencyCodeType::VALUE_EUR, '0'))->setPaymentAction(PaymentActionCodeType::VALUE_SALE)->setNotifyURL($this->getIpnUrl());
        $paymentDetails = [
            $paymentDetails,
        ];
        $billingAgreements = [
            new BillingAgreementDetailsType(BillingCodeType::VALUE_RECURRING_PAYMENTS, $upgradePlan->getDescription(), MerchantPullPaymentCodeType::VALUE_INSTANT_ONLY),
        ];
        $details->setBillingAgreementDetails($billingAgreements)
            ->setBrandName('Providr.IO')
            ->setCpp_cart_border_color('1ab394')
            ->setCpp_header_back_color('1ab394')
            ->setCpp_header_border_color('1ab394')
            ->setCpp_payflow_color('1ab394')
            ->setCancelURL($cancelUrl)
            ->setLandingPage(LandingPageType::VALUE_LOGIN)
            ->setNoShipping('1')
            ->setOrderTotal(new BasicAmountType(CurrencyCodeType::VALUE_EUR, (string) $upgradePlan->getAmount()))
            ->setPaymentAction(PaymentActionCodeType::VALUE_SALE)
            ->setPaymentDetails($paymentDetails)
            ->setReturnURL($returnUrl);
        $request->setSetExpressCheckoutRequestDetails($details);
        // send request
        $result = $set->SetExpressCheckout($req);
        $this->getManager()->logSoap($set, 'SetExpressCheckout');
        // handle response
        $token = '';
        if ($result instanceof SetExpressCheckoutResponseType) {
            if (AckCodeType::VALUE_FAILURE === $result->getAck() || AckCodeType::VALUE_FAILURE_WITH_WARNING === $result->getAck()) {
                throw new PayPalExpressChekoutAckErrorException($result->getErrors());
            } else {
                $token = $result->getToken();
            }
        } else {
            throw new PaymentException($set->getLastErrorForMethod(sprintf('%s::%s', get_class($set), 'setSetExpressCheckoutRequestDetails'))->getMessage());
        }

        return new RedirectResponse($this->getCheckoutUrl($token));
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Payment\AbstractPayment::cancelSubscriptionUsingUpgradePlan()
     */
    protected function cancelSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan, $note = null)
    {
        // main vars
        $manage = $this->getManager()->getManageCaller();
        $req = $this->getManager()->getManageRecurringProfileRequest($upgradePlan->getUser()->getBillingPlanToken(), $note);
        // send request
        $result = $manage->ManageRecurringPaymentsProfileStatus($req);
        $this->getManager()->logSoap($manage, 'ManageRecurringPaymentsProfileStatus');
        // handle response
        if ($result instanceof ManageRecurringPaymentsProfileStatusResponseType) {
            if (AckCodeType::VALUE_FAILURE === $result->getAck() || AckCodeType::VALUE_FAILURE_WITH_WARNING === $result->getAck()) {
                throw new PayPalExpressChekoutAckErrorException($result->getErrors());
            }
        } else {
            throw new PaymentException($manage->getLastErrorForMethod(sprintf('%s::%s', get_class($manage), 'ManageRecurringPaymentsProfileStatus'))->getMessage());
        }

        return true;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Payment\AbstractPayment::handleIpnEvent()
     */
    protected function handleIpnEvent(Request $request)
    {
        $eventData = $request->request->all();
        if (is_array($eventData) && !empty($eventData)) {
            $this->dispatchEvent(PayPalEvent::NAME, new PayPalEvent($eventData));
        } else {
            throw new InvalidArgumentException(sprintf('Invalid event data: %s', json_encode($eventData, true)));
        }
    }

    /**
     * @return string[]
     */
    public function dumpSettings()
    {
        return [
            'version' => $this->getVersion(),
        ];
    }

    /**
     * @return string
     */
    public function getVersion()
    {
        return $this->getSetting('version');
    }

    /**
     * @return string
     */
    public function getIpnUrl()
    {
        return $this->getManager()->getIpnUrl();
    }

    /**
     * @param string $token
     *
     * @return string
     */
    public function getCheckoutUrl($token)
    {
        return sprintf($this->getSetting('checkoutUrl'), $token);
    }

    /**
     * @return PayPalManager
     */
    public function getManager()
    {
        return parent::getManager();
    }
}
