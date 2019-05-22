<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GeocodeResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GeocodeResponseBody.
 */
class GeocodeResponseBody extends AbstractStructBase
{
    /**
     * The Locations
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGeocodeOutputLocation
     */
    public $Locations;

    /**
     * Constructor method for GeocodeResponseBody.
     *
     * @uses GeocodeResponseBody::setLocations()
     *
     * @param \ArrayType\ArrayOfGeocodeOutputLocation $locations
     */
    public function __construct(\ArrayType\ArrayOfGeocodeOutputLocation $locations = null)
    {
        $this
            ->setLocations($locations);
    }

    /**
     * Get Locations value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGeocodeOutputLocation|null
     */
    public function getLocations()
    {
        return isset($this->Locations) ? $this->Locations : null;
    }

    /**
     * Set Locations value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGeocodeOutputLocation $locations
     *
     * @return \StructType\GeocodeResponseBody
     */
    public function setLocations(\ArrayType\ArrayOfGeocodeOutputLocation $locations = null)
    {
        if (is_null($locations) || (is_array($locations) && empty($locations))) {
            unset($this->Locations);
        } else {
            $this->Locations = $locations;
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
     * @return \StructType\GeocodeResponseBody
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
