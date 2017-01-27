<?php

namespace AppBundle\Payment\PayPal;

use AppBundle\Payment\AbstractPayment;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use AppBundle\Entity\UpgradePlan;

class PayPalPayment extends AbstractPayment
{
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
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::handleIpnEvent()
     */
    protected function handleIpnEvent($event)
    {
    }
    /**
     * @return ApiContext
     */
    protected function getContext()
    {
        $context = new ApiContext(new OAuthTokenCredential($this->getClientId(), $this->getClientSecret()));
        $context->setConfig(array(
            'log.LogEnabled' => $this->getDebug(),
            'log.FileName' => $this->getDebugFile(),
            'log.LogLevel' => $this->getDebugLevel(),
        ));
        return $context;
    }
    /**
     * @return string[]
     */
    public function dumpSettings()
    {
        return array(
            'client_id' => $this->getClientId(),
            'client_secret' => $this->getClientSecret(),
        );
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
     * @return string
     */
    public function getDebug()
    {
        return $this->getSetting('debug');
    }
    /**
     * @return string
     */
    public function getDebugLevel()
    {
        return $this->getSetting('debug_level');
    }
    /**
     * @return string
     */
    public function getDebugFile()
    {
        return $this->getSetting('debug_file');
    }
}
