<?php

namespace AppBundle\Payment;

class PaymentSettings
{
    /**
     * @var array $settings
     */
    protected $settings;
    /**
     * @param array $settings
     */
    public function __construct(array $settings = array())
    {
        $this->settings = $settings;
    }
    /**
     * @param string $param
     * @return mixed
     */
    public function getValue($param, $fallback = null)
    {
        return array_key_exists($param, $this->settings) ? $this->settings[$param] : $fallback;
    }
}
