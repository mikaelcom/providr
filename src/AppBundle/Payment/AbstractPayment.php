<?php

namespace AppBundle\Payment;

abstract class AbstractPayment
{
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
     */
    public function __construct(PaymentSettings $settings, $section)
    {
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
}
