<?php

namespace AppBundle\Payment\PayPal;

use AppBundle\Payment\AbstractPayment;
use AppBundle\Entity\UpgradePlan;
use PayPal\ServiceType\Set;
use PayPal\EnumType\BillingCodeType;
use PayPal\StructType\SetExpressCheckoutReq;
use PayPal\StructType\SetExpressCheckoutRequestType;
use PayPal\StructType\SetExpressCheckoutRequestDetailsType;
use PayPal\StructType\BasicAmountType;
use PayPal\EnumType\CurrencyCodeType;
use PayPal\StructType\BillingAgreementDetailsType;
use PayPal\ServiceType\Create;
use PayPal\StructType\CreateBillingAgreementReq;
use PayPal\StructType\CreateBillingAgreementRequestType;
use PayPal\StructType\CreateBillingAgreementResponseType;
use Symfony\Component\HttpFoundation\Request;

class PayPalPayment extends AbstractPayment
{
    /**
     * @param unknown $token
     * @return CreateBillingAgreementResponseType|boolean
     */
    public function createBillingAggreement($token)
    {
        $create = $this->getManager()->getCreateCaller();
        $request = new CreateBillingAgreementRequestType();
        $request->setToken($token)->setDetailLevel($this->getDetailLevel())->setVersion($this->getVersion());
        $req = new CreateBillingAgreementReq($request);
        return $create->CreateBillingAgreement($req);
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
        $set = $this->getManager()->getSetCaller();
        $details = new SetExpressCheckoutRequestDetailsType(new BasicAmountType(CurrencyCodeType::VALUE_EUR, 0));
        $details->setBillingAgreementDetails(new BillingAgreementDetailsType(BillingCodeType::VALUE_MERCHANT_INITIATED_BILLING_SINGLE_AGREEMENT, $upgradePlan->getBillingPlan()));
        $request = new SetExpressCheckoutRequestType($details);
        $request->setVersion($this->getVersion())->setDetailLevel($this->getDetailLevel());
        $req = new SetExpressCheckoutReq($request);
        $set->SetExpressCheckout($req);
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
     * @return PayPalManager
     */
    public function getManager()
    {
        return parent::getManager();
    }
}
