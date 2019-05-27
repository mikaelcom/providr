<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DriveTimePolygonRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:DriveTimePolygonRequestBody.
 */
class DriveTimePolygonRequestBody extends AbstractStructBase
{
    /**
     * The Center
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Coordinates
     */
    public $Center;
    /**
     * The Minutes
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $Minutes;
    /**
     * The RouteOptions
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RouteOptions
     */
    public $RouteOptions;
    /**
     * The Region
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $Region;

    /**
     * Constructor method for DriveTimePolygonRequestBody.
     *
     * @uses DriveTimePolygonRequestBody::setCenter()
     * @uses DriveTimePolygonRequestBody::setMinutes()
     * @uses DriveTimePolygonRequestBody::setRouteOptions()
     * @uses DriveTimePolygonRequestBody::setRegion()
     *
     * @param \StructType\Coordinates  $center
     * @param int                      $minutes
     * @param \StructType\RouteOptions $routeOptions
     * @param string                   $region
     */
    public function __construct(\StructType\Coordinates $center = null, $minutes = null, \StructType\RouteOptions $routeOptions = null, $region = null)
    {
        $this
            ->setCenter($center)
            ->setMinutes($minutes)
            ->setRouteOptions($routeOptions)
            ->setRegion($region);
    }

    /**
     * Get Center value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Coordinates|null
     */
    public function getCenter()
    {
        return isset($this->Center) ? $this->Center : null;
    }

    /**
     * Set Center value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\Coordinates $center
     *
     * @return \StructType\DriveTimePolygonRequestBody
     */
    public function setCenter(\StructType\Coordinates $center = null)
    {
        if (is_null($center) || (is_array($center) && empty($center))) {
            unset($this->Center);
        } else {
            $this->Center = $center;
        }

        return $this;
    }

    /**
     * Get Minutes value.
     *
     * @return int|null
     */
    public function getMinutes()
    {
        return $this->Minutes;
    }

    /**
     * Set Minutes value.
     *
     * @param int $minutes
     *
     * @return \StructType\DriveTimePolygonRequestBody
     */
    public function setMinutes($minutes = null)
    {
        // validation for constraint: int
        if (!is_null($minutes) && !is_numeric($minutes)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($minutes)), __LINE__);
        }
        $this->Minutes = $minutes;

        return $this;
    }

    /**
     * Get RouteOptions value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RouteOptions|null
     */
    public function getRouteOptions()
    {
        return isset($this->RouteOptions) ? $this->RouteOptions : null;
    }

    /**
     * Set RouteOptions value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\RouteOptions $routeOptions
     *
     * @return \StructType\DriveTimePolygonRequestBody
     */
    public function setRouteOptions(\StructType\RouteOptions $routeOptions = null)
    {
        if (is_null($routeOptions) || (is_array($routeOptions) && empty($routeOptions))) {
            unset($this->RouteOptions);
        } else {
            $this->RouteOptions = $routeOptions;
        }

        return $this;
    }

    /**
     * Get Region value.
     *
     * @return string|null
     */
    public function getRegion()
    {
        return $this->Region;
    }

    /**
     * Set Region value.
     *
     * @uses \EnumType\DataRegion::valueIsValid()
     * @uses \EnumType\DataRegion::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $region
     *
     * @return \StructType\DriveTimePolygonRequestBody
     */
    public function setRegion($region = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\DataRegion::valueIsValid($region)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $region, implode(', ', \EnumType\DataRegion::getValidValues())), __LINE__);
        }
        $this->Region = $region;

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
     * @return \StructType\DriveTimePolygonRequestBody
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
