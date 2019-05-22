<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RouteMatrixRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:RouteMatrixRequestBody.
 */
class RouteMatrixRequestBody extends AbstractStructBase
{
    /**
     * The Origins
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfLocation
     */
    public $Origins;
    /**
     * The Destinations
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfLocation
     */
    public $Destinations;
    /**
     * The Options
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RouteOptions
     */
    public $Options;

    /**
     * Constructor method for RouteMatrixRequestBody.
     *
     * @uses RouteMatrixRequestBody::setOrigins()
     * @uses RouteMatrixRequestBody::setDestinations()
     * @uses RouteMatrixRequestBody::setOptions()
     *
     * @param \ArrayType\ArrayOfLocation $origins
     * @param \ArrayType\ArrayOfLocation $destinations
     * @param \StructType\RouteOptions   $options
     */
    public function __construct(\ArrayType\ArrayOfLocation $origins = null, \ArrayType\ArrayOfLocation $destinations = null, \StructType\RouteOptions $options = null)
    {
        $this
            ->setOrigins($origins)
            ->setDestinations($destinations)
            ->setOptions($options);
    }

    /**
     * Get Origins value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfLocation|null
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
     * @param \ArrayType\ArrayOfLocation $origins
     *
     * @return \StructType\RouteMatrixRequestBody
     */
    public function setOrigins(\ArrayType\ArrayOfLocation $origins = null)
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
     * @return \ArrayType\ArrayOfLocation|null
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
     * @param \ArrayType\ArrayOfLocation $destinations
     *
     * @return \StructType\RouteMatrixRequestBody
     */
    public function setDestinations(\ArrayType\ArrayOfLocation $destinations = null)
    {
        if (is_null($destinations) || (is_array($destinations) && empty($destinations))) {
            unset($this->Destinations);
        } else {
            $this->Destinations = $destinations;
        }

        return $this;
    }

    /**
     * Get Options value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RouteOptions|null
     */
    public function getOptions()
    {
        return isset($this->Options) ? $this->Options : null;
    }

    /**
     * Set Options value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\RouteOptions $options
     *
     * @return \StructType\RouteMatrixRequestBody
     */
    public function setOptions(\StructType\RouteOptions $options = null)
    {
        if (is_null($options) || (is_array($options) && empty($options))) {
            unset($this->Options);
        } else {
            $this->Options = $options;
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
     * @return \StructType\RouteMatrixRequestBody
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
