<?php

namespace AppBundle\Payment\PayPal;

use AppBundle\Payment\AbstractPaymentManager;
use PayPal\ServiceType\Set;
use PayPal\ServiceType\Create;
use PayPal\ServiceType\_Do;
use PayPal\ServiceType\Get;
use PayPal\EnumType\DetailLevelCodeType;
use PayPal\EnumType\PaymentActionCodeType;
use PayPal\StructType\CustomSecurityHeaderType;
use PayPal\StructType\UserIdPasswordType;
use PayPal\StructType\SetExpressCheckoutReq;
use PayPal\StructType\SetExpressCheckoutRequestType;
use PayPal\StructType\AbstractRequestType;
use PayPal\StructType\GetExpressCheckoutDetailsReq;
use PayPal\StructType\GetExpressCheckoutDetailsRequestType;
use PayPal\StructType\DoExpressCheckoutPaymentReq;
use PayPal\StructType\DoExpressCheckoutPaymentRequestType;
use PayPal\StructType\DoExpressCheckoutPaymentRequestDetailsType;
use PayPal\StructType\GetExpressCheckoutDetailsResponseType;
use PayPal\StructType\CreateBillingAgreementReq;
use PayPal\StructType\CreateBillingAgreementRequestType;
use PayPal\StructType\DoReferenceTransactionReq;
use PayPal\StructType\DoReferenceTransactionRequestType;
use PayPal\StructType\DoExpressCheckoutPaymentResponseType;
use PayPal\StructType\DoReferenceTransactionRequestDetailsType;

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
        return $this->initiateCaller(new Create());
    }
    /**
     * @return _Do
     */
    public function getDoCaller()
    {
        return $this->initiateCaller(new _Do());
    }
    /**
     * @return Get
     */
    public function getGetCaller()
    {
        return $this->initiateCaller(new Get());
    }
    /**
     * @return Set
     */
    public function getSetCaller()
    {
        return $this->initiateCaller(new Set());
    }
    /**
     * @param GetExpressCheckoutDetailsResponseType $response
     * @return CreateBillingAgreementReq
     */
    public function getCreateBillingRequest(GetExpressCheckoutDetailsResponseType $response)
    {
        $responseDetails = $response->getGetExpressCheckoutDetailsResponseDetails();
        $req = new CreateBillingAgreementReq();
        return $req->setCreateBillingAgreementRequest($this->initiateRequest(new CreateBillingAgreementRequestType($responseDetails->getToken())));
    }
    /**
     * @param GetExpressCheckoutDetailsResponseType $response
     * @return DoExpressCheckoutPaymentReq
     */
    public function getDoExpressCheckoutRequest(GetExpressCheckoutDetailsResponseType $response)
    {
        $responseDetails = $response->getGetExpressCheckoutDetailsResponseDetails();
        $req = new DoExpressCheckoutPaymentReq();
        $details = new DoExpressCheckoutPaymentRequestDetailsType();
        $details->setToken($responseDetails->getToken())->setPayerID($responseDetails->getPayerInfo()->getPayerID())->setPaymentDetails($responseDetails->getPaymentDetails());
        return $req->setDoExpressCheckoutPaymentRequest($this->initiateRequest(new DoExpressCheckoutPaymentRequestType($details)));
    }
    /**
     * @param DoExpressCheckoutPaymentResponseType $response
     * @return DoReferenceTransactionReq
     */
    public function getDoReferenceTransactionRequest(DoExpressCheckoutPaymentResponseType $response)
    {
        $responseDetails = $response->getDoExpressCheckoutPaymentResponseDetails();
        $req = new DoReferenceTransactionReq();
        $details = new DoReferenceTransactionRequestDetailsType();
        $details->setReferenceID($responseDetails->getBillingAgreementID())->setPaymentAction(PaymentActionCodeType::VALUE_SALE);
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
    protected function initiateCaller($caller)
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
