<?php

namespace App\Payment;

use Psr\Container\ContainerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\TwigEngine;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Routing\Router;
use Monolog\Logger;
use Symfony\Component\Routing\RouterInterface;
use Twig\Environment;

abstract class AbstractPaymentManager
{
    /**
     * @var Environment
     */
    protected $twig;

    /**
     * @var PaymentSettings
     */
    protected $settings;

    /**
     * @var string
     */
    private $section;

    /**
     * @var RouterInterface
     */
    private $router;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @var EventDispatcherInterface
     */
    private $eventDispatcher;

    /**
     * @param PaymentSettings    $settings
     * @param string             $section
     * @param ContainerInterface $container
     */
    public function __construct(
        PaymentSettings $settings,
        $section,
        Environment $twig,
        RouterInterface $router,
        LoggerInterface $logger,
        EventDispatcherInterface $eventDispatcher
    )
    {
        $this->twig = $twig;
        $this->settings = $settings;
        $this->section = $section;
        $this->router = $router;
        $this->logger = $logger;
        $this->eventDispatcher = $eventDispatcher;
    }

    /**
     * @return string
     */
    public function getSellerName()
    {
        return $this->getGeneralSetting('seller_name');
    }

    /**
     * @return Environment
     */
    public function getTemplating()
    {
        return $this->twig;
    }

    /**
     * @return Router
     */
    public function getRouting()
    {
        return $this->router;
    }

    /**
     * @return Logger
     */
    public function getLogging()
    {
        return $this->logger;
    }

    /**
     * @param string $name
     * @param string $event
     *
     * @return \Symfony\Component\EventDispatcher\Event
     */
    public function dispatchEvent($name, $event)
    {
        return $this->eventDispatcher->dispatch($name, $event);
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
     *
     * @return string
     */
    public function getSetting($setting)
    {
        return $this->getSettingValue($setting, $this->section);
    }

    /**
     * @param string $setting
     *
     * @return string
     */
    public function getGeneralSetting($setting)
    {
        return $this->getSettingValue($setting, 'general');
    }

    /**
     * @param string $setting
     * @param string $section
     *
     * @return string
     */
    private function getSettingValue($setting, $section)
    {
        $settings = $this->settings->getValue($section, []);

        return array_key_exists($setting, $settings) ? $settings[$setting] : null;
    }
}
