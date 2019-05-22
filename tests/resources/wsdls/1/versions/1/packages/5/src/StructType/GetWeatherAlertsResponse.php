<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetWeatherAlertsResponse StructType.
 */
class GetWeatherAlertsResponse extends AbstractStructBase
{
    /**
     * The GetWeatherAlertsResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\WeatherAlertsPointsResponse
     */
    public $GetWeatherAlertsResult;

    /**
     * Constructor method for GetWeatherAlertsResponse.
     *
     * @uses GetWeatherAlertsResponse::setGetWeatherAlertsResult()
     *
     * @param \StructType\WeatherAlertsPointsResponse $getWeatherAlertsResult
     */
    public function __construct(\StructType\WeatherAlertsPointsResponse $getWeatherAlertsResult = null)
    {
        $this
            ->setGetWeatherAlertsResult($getWeatherAlertsResult);
    }

    /**
     * Get GetWeatherAlertsResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\WeatherAlertsPointsResponse|null
     */
    public function getGetWeatherAlertsResult()
    {
        return isset($this->GetWeatherAlertsResult) ? $this->GetWeatherAlertsResult : null;
    }

    /**
     * Set GetWeatherAlertsResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\WeatherAlertsPointsResponse $getWeatherAlertsResult
     *
     * @return \StructType\GetWeatherAlertsResponse
     */
    public function setGetWeatherAlertsResult(\StructType\WeatherAlertsPointsResponse $getWeatherAlertsResult = null)
    {
        if (is_null($getWeatherAlertsResult) || (is_array($getWeatherAlertsResult) && empty($getWeatherAlertsResult))) {
            unset($this->GetWeatherAlertsResult);
        } else {
            $this->GetWeatherAlertsResult = $getWeatherAlertsResult;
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
     * @return \StructType\GetWeatherAlertsResponse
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
