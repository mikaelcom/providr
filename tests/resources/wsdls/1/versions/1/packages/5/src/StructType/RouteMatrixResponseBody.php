<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RouteMatrixResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:RouteMatrixResponseBody.
 */
class RouteMatrixResponseBody extends AbstractStructBase
{
    /**
     * The Origins
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGeocodeOutputLocation
     */
    public $Origins;
    /**
     * The Destinations
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGeocodeOutputLocation
     */
    public $Destinations;
    /**
     * The MatrixInfo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfArrayOfRouteMatrixInfo
     */
    public $MatrixInfo;

    /**
     * Constructor method for RouteMatrixResponseBody.
     *
     * @uses RouteMatrixResponseBody::setOrigins()
     * @uses RouteMatrixResponseBody::setDestinations()
     * @uses RouteMatrixResponseBody::setMatrixInfo()
     *
     * @param \ArrayType\ArrayOfGeocodeOutputLocation  $origins
     * @param \ArrayType\ArrayOfGeocodeOutputLocation  $destinations
     * @param \ArrayType\ArrayOfArrayOfRouteMatrixInfo $matrixInfo
     */
    public function __construct(\ArrayType\ArrayOfGeocodeOutputLocation $origins = null, \ArrayType\ArrayOfGeocodeOutputLocation $destinations = null, \ArrayType\ArrayOfArrayOfRouteMatrixInfo $matrixInfo = null)
    {
        $this
            ->setOrigins($origins)
            ->setDestinations($destinations)
            ->setMatrixInfo($matrixInfo);
    }

    /**
     * Get Origins value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGeocodeOutputLocation|null
     */
    public function getOrigins()
    {
        return isset($this->Origins) ? $this->Origins : null;
    }

    /**
     * Set Origins value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGeocodeOutputLocation $origins
     *
     * @return \StructType\RouteMatrixResponseBody
     */
    public function setOrigins(\ArrayType\ArrayOfGeocodeOutputLocation $origins = null)
    {
        if (is_null($origins) || (is_array($origins) && empty($origins))) {
            unset($this->Origins);
        } else {
            $this->Origins = $origins;
        }

        return $this;
    }

    /**
     * Get Destinations value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGeocodeOutputLocation|null
     */
    public function getDestinations()
    {
        return isset($this->Destinations) ? $this->Destinations : null;
    }

    /**
     * Set Destinations value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGeocodeOutputLocation $destinations
     *
     * @return \StructType\RouteMatrixResponseBody
     */
    public function setDestinations(\ArrayType\ArrayOfGeocodeOutputLocation $destinations = null)
    {
        if (is_null($destinations) || (is_array($destinations) && empty($destinations))) {
            unset($this->Destinations);
        } else {
            $this->Destinations = $destinations;
        }

        return $this;
    }

    /**
     * Get MatrixInfo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfArrayOfRouteMatrixInfo|null
     */
    public function getMatrixInfo()
    {
        return isset($this->MatrixInfo) ? $this->MatrixInfo : null;
    }

    /**
     * Set MatrixInfo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfArrayOfRouteMatrixInfo $matrixInfo
     *
     * @return \StructType\RouteMatrixResponseBody
     */
    public function setMatrixInfo(\ArrayType\ArrayOfArrayOfRouteMatrixInfo $matrixInfo = null)
    {
        if (is_null($matrixInfo) || (is_array($matrixInfo) && empty($matrixInfo))) {
            unset($this->MatrixInfo);
        } else {
            $this->MatrixInfo = $matrixInfo;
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
     * @return \StructType\RouteMatrixResponseBody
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
