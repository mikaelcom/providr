<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WeatherAlertsReport StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WeatherAlertsReport.
 */
class WeatherAlertsReport extends Report
{
    /**
     * The WeatherAlerts
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfWeatherAlertEvent
     */
    public $WeatherAlerts;

    /**
     * Constructor method for WeatherAlertsReport.
     *
     * @uses WeatherAlertsReport::setWeatherAlerts()
     *
     * @param \ArrayType\ArrayOfWeatherAlertEvent $weatherAlerts
     */
    public function __construct(\ArrayType\ArrayOfWeatherAlertEvent $weatherAlerts = null)
    {
        $this
            ->setWeatherAlerts($weatherAlerts);
    }

    /**
     * Get WeatherAlerts value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfWeatherAlertEvent|null
     */
    public function getWeatherAlerts()
    {
        return isset($this->WeatherAlerts) ? $this->WeatherAlerts : null;
    }

    /**
     * Set WeatherAlerts value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfWeatherAlertEvent $weatherAlerts
     *
     * @return \StructType\WeatherAlertsReport
     */
    public function setWeatherAlerts(\ArrayType\ArrayOfWeatherAlertEvent $weatherAlerts = null)
    {
        if (is_null($weatherAlerts) || (is_array($weatherAlerts) && empty($weatherAlerts))) {
            unset($this->WeatherAlerts);
        } else {
            $this->WeatherAlerts = $weatherAlerts;
        }

        return $this;
    }

    /**
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\WeatherAlertsReport
     */
    public static function __set_state(array $array)
    {
        return parent::__set_state($array);
    }

    /**
     * Method returning the class name.
     *
     * @return string __CLASS__
     */
    public function __toString()
    {
        return __CLASS__;
    }
}
