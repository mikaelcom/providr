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
use PayPal\StructType\GetExpressCheckoutDetailsResponseType;
use PayPal\StructType\GetExpressCheckoutDetailsResponseDetailsType;
use PayPal\EnumType\PaymentActionCodeType;
use PayPal\EnumType\CurrencyCodeType;
use PayPal\EnumType\LandingPageType;
use PayPal\EnumType\AckCodeType;
use PayPal\EnumType\BillingCodeType;
use PayPal\EnumType\MerchantPullPaymentCodeType;

class PayPalPayment extends AbstractPayment
{
    /**
     * @param string $token
     * @throws PayPayExpressChekoutAckErrorException
     * @throws PaymentException
     * @return GetExpressCheckoutDetailsResponseDetailsType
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
                return $result->getGetExpressCheckoutDetailsResponseDetails();
            }
        } else {
            throw new PaymentException($get->getLastErrorForMethod(sprintf('%s::%s', get_class($get), 'GetExpressCheckoutDetails'))->getMessage());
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
        $paymentDetails->setItemTotal(new BasicAmountType(CurrencyCodeType::VALUE_EUR, '0'))->setPaymentAction(PaymentActionCodeType::VALUE_SALE);
        $paymentDetails = array(
            $paymentDetails,
        );
        $billingAgreements = array(
            new BillingAgreementDetailsType(BillingCodeType::VALUE_MERCHANT_INITIATED_BILLING_SINGLE_AGREEMENT, $upgradePlan->getPlan(), MerchantPullPaymentCodeType::VALUE_ANY),
        );
        $details->setAllowNote('1')
            ->setBillingAgreementDetails($billingAgreements)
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
        if ($result instanceof SetExpressCheckoutResponseType) {
            if ($result->getAck() === AckCodeType::VALUE_FAILURE || $result->getAck() === AckCodeType::VALUE_FAILURE_WITH_WARNING) {
                throw new PayPayExpressChekoutAckErrorException($result->getErrors());
            } else {
                $token = $result->getToken();
            }
        } else {
            throw new PaymentException($set->getLastErrorForMethod(sprintf('%s::%s', get_class($set), 'setSetExpressCheckoutRequestDetails'))->getMessage());
        }
        return new RedirectResponse(sprintf($this->getCheckoutUrl(), $token));
    }
    /**
     * @param UpgradePlan $upgradePlan
     * @param string $token
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    protected function getConfirmPaymentDetails(UpgradePlan $upgradePlan, $token)
    {
        $response = new RedirectResponse($this->getManager()->getRouting()->generate('admin_user_billing_upgrade_confirmpaypalpayment', array(
            'plan' => $upgradePlan->getBillingPlan(),
            'method' => $upgradePlan->getBillingMethod(),
            'periodicity' => $upgradePlan->getBillingPeriodicity(),
        )));
        return $response;
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::handleIpnEvent()
     */
    protected function handleIpnEvent(Request $request)
    {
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
     * @return string
     */
    public function getCheckoutUrl()
    {
        return $this->getSetting('checkoutUrl');
    }
    /**
     * @return PayPalManager
     */
    public function getManager()
    {
        return parent::getManager();
    }
}
