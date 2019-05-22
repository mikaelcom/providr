<?php

namespace App\Payment;

class PaymentSettings
{
    /**
     * @var array
     */
    protected $settings;

    /**
     * @param array $settings
     */
    public function __construct(array $settings = [])
    {
        $this->settings = $settings;
    }

    /**
     * @param string $param
     * @param null   $fallback
     *
     * @return mixed
     */
    public function getValue($param, $fallback = null)
    {
        return array_key_exists($param, $this->settings) ? $this->settings[$param] : $fallback;
    }
}
