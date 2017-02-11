<?php

namespace AppBundle\Payment\PayPal;

use AppBundle\Payment\AbstractPaymentManager;
use PayPal\ServiceType\Set;
use PayPal\ServiceType\Create;
use PayPal\ServiceType\_Do;
use PayPal\ServiceType\Get;
use PayPal\EnumType\DetailLevelCodeType;
use PayPal\EnumType\PaymentActionCodeType;
use PayPal\StructType\PaymentDetailsType;
use PayPal\StructType\CustomSecurityHeaderType;
use PayPal\StructType\UserIdPasswordType;
use PayPal\StructType\SetExpressCheckoutReq;
use PayPal\StructType\SetExpressCheckoutRequestType;
use PayPal\StructType\AbstractRequestType;
use PayPal\StructType\GetExpressCheckoutDetailsReq;
use PayPal\StructType\GetExpressCheckoutDetailsRequestType;
use PayPal\StructType\CreateBillingAgreementReq;
use PayPal\StructType\CreateBillingAgreementRequestType;
use PayPal\StructType\DoReferenceTransactionReq;
use PayPal\StructType\DoReferenceTransactionRequestType;
use PayPal\StructType\DoExpressCheckoutPaymentResponseType;
use PayPal\StructType\DoReferenceTransactionRequestDetailsType;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;
use PayPal\ClassMap;

class PayPalManager extends AbstractPaymentManager
{
    /**
     * @var string
     */
    const METHOD = 'paypal';
    /**
     * @return Create
     */
    public function getCreateCaller()
    {
        return $this->initiateCaller(Create::class);
    }
    /**
     * @return _Do
     */
    public function getDoCaller()
    {
        return $this->initiateCaller(_Do::class);
    }
    /**
     * @return Get
     */
    public function getGetCaller()
    {
        return $this->initiateCaller(Get::class);
    }
    /**
     * @return Set
     */
    public function getSetCaller()
    {
        return $this->initiateCaller(Set::class);
    }
    /**
     * @param string $token
     * @return CreateBillingAgreementReq
     */
    public function getCreateBillingAgreementRequest($token)
    {
        $req = new CreateBillingAgreementReq();
        return $req->setCreateBillingAgreementRequest($this->initiateRequest(new CreateBillingAgreementRequestType($token)));
    }
    /**
     * @param DoExpressCheckoutPaymentResponseType $response
     * @param PaymentDetailsType $paymentDetails
     * @return DoReferenceTransactionReq
     */
    public function getDoReferenceTransactionRequest($billingAgreementId, PaymentDetailsType $paymentDetails)
    {
        $req = new DoReferenceTransactionReq();
        $details = new DoReferenceTransactionRequestDetailsType();
        $details->setReferenceID($billingAgreementId)->setPaymentAction(PaymentActionCodeType::VALUE_SALE)->setPaymentDetails($paymentDetails);
        return $req->setDoReferenceTransactionRequest($this->initiateRequest(new DoReferenceTransactionRequestType($details)));
    }
    /**
     * @param $token
     * @return GetExpressCheckoutDetailsReq
     */
    public function getGetExpressCheckoutRequest($token)
    {
        $req = new GetExpressCheckoutDetailsReq();
        return $req->setGetExpressCheckoutDetailsRequest($this->initiateRequest(new GetExpressCheckoutDetailsRequestType($token)));
    }
    /**
     * @return SetExpressCheckoutReq
     */
    public function getSetExpressCheckoutRequest()
    {
        $req = new SetExpressCheckoutReq();
        return $req->setSetExpressCheckoutRequest($this->initiateRequest(new SetExpressCheckoutRequestType()));
    }
    /**
     * @param Set|_Do|Create|Get $caller
     * @return Set|_Do|Create|Get
     */
    protected function initiateCaller($callerClass)
    {
        $caller = new $callerClass(array(
            AbstractSoapClientBase::WSDL_CLASSMAP => ClassMap::get(),
            AbstractSoapClientBase::WSDL_URL => $this->getSetting('wsdlUrl'),
        ));
        $credentials = new CustomSecurityHeaderType();
        $userIdPassword = new UserIdPasswordType();
        $userIdPassword->setPassword($this->getSetting('password'))->setSignature($this->getSetting('signature'))->setUsername($this->getSetting('username'));
        $credentials->setCredentials($userIdPassword);
        return $caller->setSoapHeaderRequesterCredentials($credentials)->setLocation($this->getSetting('endpoint'));
    }
    /**
     * @param AbstractRequestType $request
     * @return AbstractRequestType
     */
    protected function initiateRequest(AbstractRequestType $request)
    {
        return $request->setVersion($this->getSetting('version'))->setDetailLevel(array(
            DetailLevelCodeType::VALUE_RETURN_ALL,
        ));
    }
    /**
     * @param AbstractSoapClientBase $caller
     * @param string $method
     */
    public function logSoap(AbstractSoapClientBase $caller, $method)
    {
        $this->getLogging()->info(sprintf("############## %s:%s START ##############", get_class($caller), $method));
        $this->getLogging()->info(sprintf('Request: %s', $caller->getLastRequest()));
        $this->getLogging()->info(sprintf('Response: %s', $caller->getLastResponse()));
        $this->getLogging()->info(sprintf("############## %s:%s END ##############", get_class($caller), $method));
    }
}
