<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WeatherAlertsPointsRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WeatherAlertsPointsRequestBody.
 */
class WeatherAlertsPointsRequestBody extends WeatherAlertsBaseRequestBody
{
    /**
     * The Points
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfCoordinates
     */
    public $Points;

    /**
     * Constructor method for WeatherAlertsPointsRequestBody.
     *
     * @uses WeatherAlertsPointsRequestBody::setPoints()
     *
     * @param \ArrayType\ArrayOfCoordinates $points
     */
    public function __construct(\ArrayType\ArrayOfCoordinates $points = null)
    {
        $this
            ->setPoints($points);
    }

    /**
     * Get Points value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfCoordinates|null
     */
    public function getPoints()
    {
        return isset($this->Points) ? $this->Points : null;
    }

    /**
     * Set Points value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfCoordinates $points
     *
     * @return \StructType\WeatherAlertsPointsRequestBody
     */
    public function setPoints(\ArrayType\ArrayOfCoordinates $points = null)
    {
        if (is_null($points) || (is_array($points) && empty($points))) {
            unset($this->Points);
        } else {
            $this->Points = $points;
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
     * @return \StructType\WeatherAlertsPointsRequestBody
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
