<?php

namespace AppBundle\Payment\PayPal;

use AppBundle\Payment\AbstractPayment;
use AppBundle\Entity\UpgradePlan;
use AppBundle\Payment\Exception\PaymentException;
use AppBundle\Payment\Exception\PayPayExpressChekoutAckErrorException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Router;
use PayPal\StructType\SetExpressCheckoutResponseType;
use PayPal\StructType\SetExpressCheckoutRequestDetailsType;
use PayPal\StructType\PaymentDetailsType;
use PayPal\StructType\BasicAmountType;
use PayPal\StructType\BillingAgreementDetailsType;
use PayPal\StructType\CreateBillingAgreementResponseType;
use PayPal\StructType\GetExpressCheckoutDetailsResponseType;
use PayPal\StructType\DoReferenceTransactionResponseType;
use PayPal\EnumType\PaymentActionCodeType;
use PayPal\EnumType\CurrencyCodeType;
use PayPal\EnumType\LandingPageType;
use PayPal\EnumType\AckCodeType;
use PayPal\EnumType\BillingCodeType;
use PayPal\EnumType\MerchantPullPaymentCodeType;
use AppBundle\Entity\User;
use AppBundle\Event\Payment\PayPalEvent;

class PayPalPayment extends AbstractPayment
{
    /**
     * @param string $token
     * @throws PayPayExpressChekoutAckErrorException
     * @throws PaymentException
     * @return GetExpressCheckoutDetailsResponseType
     */
    public function getExpressCheckoutDetailsForBillingAgreement($token)
    {
        // main vars
        $get = $this->getManager()->getGetCaller();
        $req = $this->getManager()->getGetExpressCheckoutRequest($token);
        // send request
        $result = $get->GetExpressCheckoutDetails($req);
        $this->getManager()->logSoap($get, 'GetExpressCheckoutDetails');
        if ($result instanceof GetExpressCheckoutDetailsResponseType) {
            if ($result->getAck() === AckCodeType::VALUE_FAILURE || $result->getAck() === AckCodeType::VALUE_FAILURE_WITH_WARNING) {
                throw new PayPayExpressChekoutAckErrorException($result->getErrors());
            } else {
                return $result;
            }
        } else {
            throw new PaymentException($get->getLastErrorForMethod(sprintf('%s::%s', get_class($get), 'GetExpressCheckoutDetails'))->getMessage());
        }
    }
    /**
     * @param string $token
     * @param User $user
     * @param string $plan
     * @throws PayPayExpressChekoutAckErrorException
     * @throws PaymentException
     * @return string Billing Agreement ID
     */
    public function confirmExpressCheckoutDetailsForBillingAgreement($token, User $user, $plan)
    {
        // main vars
        $details = $this->getExpressCheckoutDetailsForBillingAgreement($token);
        $create = $this->getManager()->getCreateCaller();
        $req = $this->getManager()->getCreateBillingAgreementRequest($token);
        // send request
        $result = $create->CreateBillingAgreement($req);
        $this->getManager()->logSoap($create, 'CreateBillingAgreement');
        if ($result instanceof CreateBillingAgreementResponseType) {
            if ($result->getAck() === AckCodeType::VALUE_FAILURE || $result->getAck() === AckCodeType::VALUE_FAILURE_WITH_WARNING) {
                throw new PayPayExpressChekoutAckErrorException($result->getErrors());
            } else {
                $this->initiateBillingAgreementPayments($result->getBillingAgreementID(), $details, $plan);
                $user->setBillingPlanToken($result->getBillingAgreementID())->setPayPalCustomerId($details->getGetExpressCheckoutDetailsResponseDetails()->getPayerInfo()->getPayerID());
            }
        } else {
            throw new PaymentException($create->getLastErrorForMethod(sprintf('%s::%s', get_class($create), 'CreateBillingAgreement'))->getMessage());
        }
    }
    /**
     * @param string $billingAgreementId
     * @param GetExpressCheckoutDetailsResponseType $details
     * @param string $plan
     * @throws PayPayExpressChekoutAckErrorException
     * @throws PaymentException
     */
    protected function initiateBillingAgreementPayments($billingAgreementId, GetExpressCheckoutDetailsResponseType $details, $plan)
    {
        // main vars
        /** @var PaymentDetailsType $paymentDetails */
        $paymentDetails = $details->getGetExpressCheckoutDetailsResponseDetails()->getPaymentDetails();
        $paymentDetails = array_shift($paymentDetails);
        $paymentDetails->setShipToAddress(null)->setNotifyURL($this->getIpnUrl())->setCustom(json_encode(array(
            'plan' => $plan,
        )));
        $do = $this->getManager()->getDoCaller();
        $req = $this->getManager()->getDoReferenceTransactionRequest($billingAgreementId, $paymentDetails);
        // send request
        $result = $do->DoReferenceTransaction($req);
        $this->getManager()->logSoap($do, 'DoReferenceTransaction');
        if ($result instanceof DoReferenceTransactionResponseType) {
            if ($result->getAck() === AckCodeType::VALUE_FAILURE || $result->getAck() === AckCodeType::VALUE_FAILURE_WITH_WARNING) {
                throw new PayPayExpressChekoutAckErrorException($result->getErrors());
            }
        } else {
            throw new PaymentException($do->getLastErrorForMethod(sprintf('%s::%s', get_class($do), 'DoReferenceTransaction'))->getMessage());
        }
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::getPaymentFormTpl()
     */
    protected function getPaymentFormTpl()
    {
        return 'AppBundle:Payment:PayPal/login_with_paypal.html.twig';
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::proceedSubscriptionUsingUpgradePlan()
     */
    protected function proceedSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan)
    {
        // main vars
        $set = $this->getManager()->getSetCaller();
        $req = $this->getManager()->getSetExpressCheckoutRequest();
        $request = $req->getSetExpressCheckoutRequest();
        $params = array(
            'method' => $upgradePlan->getBillingMethod(),
            'periodicity' => $upgradePlan->getBillingPeriodicity(),
            'plan' => $upgradePlan->getBillingPlan(),
        );
        $cancelUrl = $this->getManager()->getRouting()->generate('admin_user_billing_upgrade_cancelpaypalpayment', $params, Router::ABSOLUTE_URL);
        $returnUrl = $this->getManager()->getRouting()->generate('admin_user_billing_upgrade_confirmpaypalpayment', $params, Router::ABSOLUTE_URL);
        // configure checkout
        $details = new SetExpressCheckoutRequestDetailsType();
        $paymentDetails = new PaymentDetailsType();
        $paymentDetails->setItemTotal(new BasicAmountType(CurrencyCodeType::VALUE_EUR, '0'))->setPaymentAction(PaymentActionCodeType::VALUE_SALE)->setNotifyURL($this->getIpnUrl());
        $paymentDetails = array(
            $paymentDetails,
        );
        $billingAgreements = array(
            new BillingAgreementDetailsType(BillingCodeType::VALUE_MERCHANT_INITIATED_BILLING_SINGLE_AGREEMENT, $upgradePlan->getPlan(), MerchantPullPaymentCodeType::VALUE_ANY),
        );
        $details->setBillingAgreementDetails($billingAgreements)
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
            if ($result->getAck() === AckCodeType::VALUE_FAILURE || $result->getAck() === AckCodeType::VALUE_FAILURE_WITH_WARNING) {
                throw new PayPayExpressChekoutAckErrorException($result->getErrors());
            } else {
                $token = $result->getToken();
            }
        } else {
            throw new PaymentException($set->getLastErrorForMethod(sprintf('%s::%s', get_class($set), 'setSetExpressCheckoutRequestDetails'))->getMessage());
        }
        return new RedirectResponse($this->getCheckoutUrl($token));
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::handleIpnEvent()
     */
    protected function handleIpnEvent(Request $request)
    {
        $eventData = $request->request->all();
        if (is_array($eventData) && !empty($eventData)) {
            $this->dispatchEvent(PayPalEvent::NAME, new PayPalEvent($eventData));
        } else {
            throw new \InvalidArgumentException(sprintf('Invalid event data: %s', print_r($eventData, true)));
        }
    }
    /**
     * @return string[]
     */
    public function dumpSettings()
    {
        return array(
            'version' => $this->getVersion(),
        );
    }
    /**
     * @return string
     */
    public function getVersion()
    {
        return $this->getSetting('version');
    }
    /**
     * @param string $token
     * @return string
     */
    public function getCheckoutUrl($token)
    {
        return sprintf($this->getSetting('checkoutUrl'), $token);
    }
    /**
     * @return string
     */
    public function getIpnUrl()
    {
        return $this->getSetting('ipnUrl');
    }
    /**
     * @return PayPalManager
     */
    public function getManager()
    {
        return parent::getManager();
    }
}
