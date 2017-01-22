<?php

namespace AppBundle\Payment\PayPal;

use AppBundle\Payment\AbstractPayment;
use PayPal\Api\FlowConfig;
use PayPal\Api\Presentation;
use PayPal\Api\InputFields;
use PayPal\Api\WebProfile;
use PayPal\Exception\PayPalConnectionException;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\CreateProfileResponse;

class PayPalPayment extends AbstractPayment
{
    /**
     * @return string[]
     */
    public function dumpSettings()
    {
        return array(
            'client_id' => $this->getClientId(),
            'client_secret' => $this->getClientSecret()
        );
    }
    /**
     * @param string $setting
     * @return string
     */
    protected function getSetting($setting)
    {
        $paypal = $this->settings->getValue('paypal', array());
        return array_key_exists($setting, $paypal) ? $paypal[$setting] : null;
    }
    /**
     * @return string
     */
    public function getClientId()
    {
        return $this->getSetting('client_id');
    }
    /**
     * @return string
     */
    public function getClientSecret()
    {
        return $this->getSetting('client_secret');
    }
    /**
     * @return CreateProfileResponse|PayPalConnectionException
     */
    public function createProfile()
    {
        $flowConfig = new FlowConfig();
        $flowConfig->setLandingPageType('billing')->setUserAction('commit')->setReturnUriHttpMethod('GET');
        $presentation = new Presentation();
        $presentation->setBrandName('Providr.IO')->setLocaleCode('FR')->setReturnUrlLabel('Return');
        $inputFields = new InputFields();
        $inputFields->setAllowNote(true)->setNoShipping(1)->setAddressOverride(false);
        $webProfile = new WebProfile();
        $webProfile->setFlowConfig($flowConfig)->setInputFields($inputFields)->setName('Providr.IO')->setTemporary(false);
        try {
            return $webProfile->create(new ApiContext(new OAuthTokenCredential($this->getClientId(), $this->getClientSecret())));
        } catch (PayPalConnectionException $e) {
            return $e;
        }
    }
}
