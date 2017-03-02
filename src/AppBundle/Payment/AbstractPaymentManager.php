<?php

namespace AppBundle\Payment;

use Symfony\Component\DependencyInjection\Container;
use Symfony\Bridge\Twig\TwigEngine;
use Symfony\Component\Routing\Router;
use Monolog\Logger;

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
     * @return TwigEngine
     */
    public function getTemplating()
    {
        return $this->container->get('templating');
    }
    /**
     * @return Router
     */
    public function getRouting()
    {
        return $this->container->get('router');
    }
    /**
     * @return Logger
     */
    public function getLogging()
    {
        return $this->container->get('logger');
    }
    /**
     * @param string $name
     * @param string $event
     */
    public function dispatchEvent($name, $event)
    {
        return $this->container->get('event_dispatcher')->dispatch($name, $event);
    }
    /**
     * @return string
     */
    public function getIdentifier()
    {
        return $this->section;
    }
    /**
     * @return array
     */
    public function getPaymentSettings()
    {
        return $this->settings->getValue($this->section);
    }
    /**
     * @param string $setting
     * @return string
     */
    public function getSetting($setting)
    {
        return $this->getSettingValue($setting, $this->section);
    }
    /**
     * @param string $setting
     * @return string
     */
    public function getGeneralSetting($setting)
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
