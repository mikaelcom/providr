<?php

namespace AppBundle\Payment;

use Symfony\Component\DependencyInjection\Container;

abstract class AbstractPaymentManager
{
    /**
     * @var $container
     */
    protected $container;
    /**
     * @var PaymentSettings
     */
    protected $settings;
    /**
     * @var string
     */
    private $section;
    /**
     * @param PaymentSettings $settings
     * @param string $section
     * @param Container $container
     */
    public function __construct(PaymentSettings $settings, $section, Container $container)
    {
        $this->container = $container;
        $this->settings = $settings;
        $this->section = $section;
    }
    /**
     * @return string
     */
    public function getSellerName()
    {
        return $this->getGeneralSetting('seller_name');
    }
    /**
     * @return string
     */
    public function getIdentifier()
    {
        return $this->section;
    }
    /**
     * @param string $setting
     * @return string
     */
    protected function getSetting($setting)
    {
        return $this->getSettingValue($setting, $this->section);
    }
    /**
     * @param string $setting
     * @return string
     */
    protected function getGeneralSetting($setting)
    {
        return $this->getSettingValue($setting, 'general');
    }
    /**
     * @param string $setting
     * @param string $section
     * @return string
     */
    private function getSettingValue($setting, $section)
    {
        $settings = $this->settings->getValue($section, array());
        return array_key_exists($setting, $settings) ? $settings[$setting] : null;
    }
    /**
     * @param string $name
     * @param string $event
     */
    protected function dispatchEvent($name, $event)
    {
        return $this->get('event_dispatcher')->dispatch($name, $event);
    }
}
