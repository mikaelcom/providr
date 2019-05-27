<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CustomPlaceResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:CustomPlaceResponseBody.
 */
class CustomPlaceResponseBody extends AbstractStructBase
{
    /**
     * The CustomPlaces
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfLocation
     */
    public $CustomPlaces;

    /**
     * Constructor method for CustomPlaceResponseBody.
     *
     * @uses CustomPlaceResponseBody::setCustomPlaces()
     *
     * @param \ArrayType\ArrayOfLocation $customPlaces
     */
    public function __construct(\ArrayType\ArrayOfLocation $customPlaces = null)
    {
        $this
            ->setCustomPlaces($customPlaces);
    }

    /**
     * Get CustomPlaces value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfLocation|null
     */
    public function getCustomPlaces()
    {
        return isset($this->CustomPlaces) ? $this->CustomPlaces : null;
    }

    /**
     * Set CustomPlaces value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfLocation $customPlaces
     *
     * @return \StructType\CustomPlaceResponseBody
     */
    public function setCustomPlaces(\ArrayType\ArrayOfLocation $customPlaces = null)
    {
        if (is_null($customPlaces) || (is_array($customPlaces) && empty($customPlaces))) {
            unset($this->CustomPlaces);
        } else {
            $this->CustomPlaces = $customPlaces;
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
     * @return \StructType\CustomPlaceResponseBody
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
