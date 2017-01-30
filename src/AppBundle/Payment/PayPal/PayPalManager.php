<?php

namespace AppBundle\Payment\PayPal;

use WsdlToPhp\PackageBase\SoapClientInterface;
use AppBundle\Payment\AbstractPaymentManager;
use PayPal\ServiceType\Set;
use PayPal\StructType\CustomSecurityHeaderType;
use PayPal\StructType\UserIdPasswordType;
use PayPal\StructType\SetExpressCheckoutReq;
use PayPal\StructType\SetExpressCheckoutRequestType;
use PayPal\EnumType\DetailLevelCodeType;
use PayPal\StructType\AbstractRequestType;

class PayPalManager extends AbstractPaymentManager
{
    /**
     * @return Set
     */
    public function getSetCaller()
    {
        $set = $this->initiateCaller(new Set());
        return $set;
    }
    /**
     * @return SetExpressCheckoutReq
     */
    public function getExpressCheckoutRequest()
    {
        $req = new SetExpressCheckoutReq();
        $request = new SetExpressCheckoutRequestType();
        return $req->setSetExpressCheckoutRequest($this->initiateRequest($request));
    }
    /**
     * @param SoapClientInterface $caller
     */
    protected function initiateCaller(SoapClientInterface $caller)
    {
        $credentials = new CustomSecurityHeaderType();
        $userIdPassword = new UserIdPasswordType();
        $userIdPassword->setPassword($this->getSetting('password'))->setSignature($this->getSetting('signature'))->setUsername($this->getSetting('username'));
        $credentials->setCredentials($userIdPassword);
        return $caller->setSoapHeaderRequesterCredentials($credentials);
    }
    /**
     * @param AbstractRequestType $request
     * @return AbstractRequestType
     */
    protected function initiateRequest(AbstractRequestType $request)
    {
        return $request->setVersion($this->getSetting('version'))->setDetailLevel(DetailLevelCodeType::VALUE_RETURN_ALL);
    }
}
