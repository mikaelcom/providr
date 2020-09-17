<?php

namespace App\Payment\PayPal;

use App\Payment\AbstractPaymentManager;
use App\Entity\UpgradePlan;
use App\Event\Payment\PayPalEvent;
use DateInterval;
use DateTime;
use PayPal\ServiceType\Set;
use PayPal\ServiceType\Create;
use PayPal\ServiceType\_Do;
use PayPal\ServiceType\Get;
use PayPal\ServiceType\Manage;
use PayPal\EnumType\DetailLevelCodeType;
use PayPal\EnumType\PaymentActionCodeType;
use PayPal\EnumType\BillingPeriodType;
use PayPal\EnumType\FailedPaymentActionType;
use PayPal\EnumType\StatusChangeActionType;
use PayPal\StructType\PaymentDetailsType;
use PayPal\StructType\CustomSecurityHeaderType;
use PayPal\StructType\UserIdPasswordType;
use PayPal\StructType\SetExpressCheckoutReq;
use PayPal\StructType\SetExpressCheckoutRequestType;
use PayPal\StructType\AbstractRequestType;
use PayPal\StructType\GetExpressCheckoutDetailsReq;
use PayPal\StructType\GetExpressCheckoutDetailsRequestType;
use PayPal\StructType\CreateRecurringPaymentsProfileReq;
use PayPal\StructType\CreateRecurringPaymentsProfileRequestType;
use PayPal\StructType\CreateRecurringPaymentsProfileRequestDetailsType;
use PayPal\StructType\RecurringPaymentsProfileDetailsType;
use PayPal\StructType\ScheduleDetailsType;
use PayPal\StructType\BillingPeriodDetailsType;
use PayPal\StructType\ActivationDetailsType;
use PayPal\StructType\DoExpressCheckoutPaymentReq;
use PayPal\StructType\DoExpressCheckoutPaymentRequestType;
use PayPal\StructType\DoExpressCheckoutPaymentRequestDetailsType;
use PayPal\StructType\GetExpressCheckoutDetailsResponseType;
use PayPal\StructType\ManageRecurringPaymentsProfileStatusReq;
use PayPal\StructType\ManageRecurringPaymentsProfileStatusRequestType;
use PayPal\StructType\ManageRecurringPaymentsProfileStatusRequestDetailsType;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;
use PayPal\ClassMap;

class PayPalManager extends AbstractPaymentManager
{
    /**
     * @var string
     */
    const METHOD = 'paypal';

    /**
     * @return string
     */
    public function getIpnUrl()
    {
        return $this->getSetting('ipnUrl');
    }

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
     * @return _Do|Create|Get|Set
     */
    public function getManageCaller()
    {
        return $this->initiateCaller(Manage::class);
    }

    /**
     * @param GetExpressCheckoutDetailsResponseType $details
     * @param UpgradePlan                           $plan
     *
     * @return CreateRecurringPaymentsProfileReq
     *
     * @throws \Exception
     */
    public function getCreateRecurringPaymentsProfileRequest(GetExpressCheckoutDetailsResponseType $details, UpgradePlan $plan)
    {
        $total = clone $this->getPaymentDetails($details, $plan)->getOrderTotal();
        // Initial amount should be 0 as payment has been charged just before
        $total->_set('0');
        $req = new CreateRecurringPaymentsProfileReq();
        $profileDetails = new CreateRecurringPaymentsProfileRequestDetailsType();
        $scheduleDetails = new ScheduleDetailsType();
        $scheduleDetails
            ->setDescription($plan->getDescription())
            ->setPaymentPeriod($this->getBillingPeriodDetails($details, $plan))
            ->setActivationDetails(
                new ActivationDetailsType(
                    $total,
                    FailedPaymentActionType::VALUE_CONTINUE_ON_FAILURE));
        $profileDetails
            ->setRecurringPaymentsProfileDetails($this->getRecurringPaymentsProfileDetails($plan))
            ->setScheduleDetails($scheduleDetails)
            ->setToken($plan->getPaymentToken());

        return $req->setCreateRecurringPaymentsProfileRequest($this->initiateRequest(new CreateRecurringPaymentsProfileRequestType($profileDetails)));
    }

    /**
     * @param GetExpressCheckoutDetailsResponseType $details
     * @param UpgradePlan                           $plan
     *
     * @return DoExpressCheckoutPaymentReq
     */
    public function getDoExpressCheckoutPaymentRequest(GetExpressCheckoutDetailsResponseType $details, UpgradePlan $plan)
    {
        $req = new DoExpressCheckoutPaymentReq();
        $paymentDetails = new DoExpressCheckoutPaymentRequestDetailsType(
            PaymentActionCodeType::VALUE_SALE,
            $plan->getPaymentToken(),
            $plan->getUser()->getPayPalCustomerId(),
            null,
            null,
            [
                $this->getPaymentDetails($details, $plan),
            ]
        );

        return $req->setDoExpressCheckoutPaymentRequest($this->initiateRequest(new DoExpressCheckoutPaymentRequestType($paymentDetails)));
    }

    /**
     * @param $token
     *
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
     * @param string $profileId
     * @param string $note
     * @param string $action
     *
     * @return ManageRecurringPaymentsProfileStatusReq
     */
    public function getManageRecurringProfileRequest($profileId, $note = null, $action = StatusChangeActionType::VALUE_SUSPEND)
    {
        $req = new ManageRecurringPaymentsProfileStatusReq();
        $details = new ManageRecurringPaymentsProfileStatusRequestDetailsType($profileId, $action, $note);

        return $req->setManageRecurringPaymentsProfileStatusRequest($this->initiateRequest(new ManageRecurringPaymentsProfileStatusRequestType($details)));
    }

    /**
     * @param $callerClass
     *
     * @return Set|_Do|Create|Get
     */
    protected function initiateCaller($callerClass)
    {
        $caller = new $callerClass([
            AbstractSoapClientBase::WSDL_CLASSMAP => ClassMap::get(),
            AbstractSoapClientBase::WSDL_URL => $this->getSetting('wsdlUrl'),
        ]);
        $credentials = new CustomSecurityHeaderType();
        $userIdPassword = new UserIdPasswordType();
        $userIdPassword->setPassword($this->getSetting('password'))->setSignature($this->getSetting('signature'))->setUsername($this->getSetting('username'));
        $credentials->setCredentials($userIdPassword);

        return $caller->setSoapHeaderRequesterCredentials($credentials)->setLocation($this->getSetting('endpoint'));
    }

    /**
     * @param AbstractRequestType $request
     *
     * @return AbstractRequestType
     */
    protected function initiateRequest(AbstractRequestType $request)
    {
        return $request->setVersion($this->getSetting('version'))->setDetailLevel([
            DetailLevelCodeType::VALUE_RETURN_ALL,
        ]);
    }

    /**
     * @param AbstractSoapClientBase $caller
     * @param string                 $method
     */
    public function logSoap(AbstractSoapClientBase $caller, $method)
    {
        $this->getLogging()->info(sprintf('############## %s:%s START ##############', get_class($caller), $method));
        $this->getLogging()->info(sprintf('Request: %s', $caller->getLastRequest()));
        $this->getLogging()->info(sprintf('Response: %s', $caller->getLastResponse()));
        $this->getLogging()->info(sprintf('############## %s:%s END ##############', get_class($caller), $method));
    }

    /**
     * @param GetExpressCheckoutDetailsResponseType $details
     * @param UpgradePlan                           $plan
     *
     * @return BillingPeriodDetailsType
     */
    protected function getBillingPeriodDetails(GetExpressCheckoutDetailsResponseType $details, UpgradePlan $plan)
    {
        $period = '';
        switch ($plan->getBillingPeriodicity()) {
            case UpgradePlan::PERIODICITY_MONTHLY:
                $period = BillingPeriodType::VALUE_MONTH;
                break;
            case UpgradePlan::PERIODICITY_YEARLY:
                $period = BillingPeriodType::VALUE_YEAR;
                break;
        }

        return new BillingPeriodDetailsType($period, 1, clone $this->getPaymentDetails($details, $plan)->getOrderTotal());
    }

    /**
     * @param UpgradePlan $plan
     *
     * @return RecurringPaymentsProfileDetailsType
     *
     * @throws \Exception
     */
    protected function getRecurringPaymentsProfileDetails(UpgradePlan $plan)
    {
        $date = new DateTime();
        switch ($plan->getBillingPeriodicity()) {
            case UpgradePlan::PERIODICITY_MONTHLY:
                $date->add(new DateInterval('P1M'));
                break;
            case UpgradePlan::PERIODICITY_YEARLY:
                $date->add(new DateInterval('P1Y'));
                break;
        }

        return new RecurringPaymentsProfileDetailsType($date->format(DateTime::ISO8601));
    }

    /**
     * @param GetExpressCheckoutDetailsResponseType $details
     * @param UpgradePlan                           $plan
     *
     * @return PaymentDetailsType
     */
    protected function getPaymentDetails(GetExpressCheckoutDetailsResponseType $details, UpgradePlan $plan)
    {
        /** @var PaymentDetailsType $paymentDetails */
        $paymentDetails = $details->getGetExpressCheckoutDetailsResponseDetails()->getPaymentDetails();
        $paymentDetails = array_shift($paymentDetails);
        $paymentDetails->setShipToAddress(null)->setNotifyURL($this->getIpnUrl())->setCustom(json_encode([
            PayPalEvent::PLAN_TOKEN_KEY => $plan->getUser()->getPlanValue($plan->getBillingPlan()),
            PayPalEvent::PAYMENT_TOKEN_KEY => $plan->getPaymentToken(),
            PayPalEvent::PROVIDR_PAYPAL_IPN_EVENT => true,
        ]));

        return clone $paymentDetails;
    }
}
