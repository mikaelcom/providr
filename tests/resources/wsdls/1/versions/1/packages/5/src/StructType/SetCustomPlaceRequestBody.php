<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SetCustomPlaceRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SetCustomPlaceRequestBody.
 */
class SetCustomPlaceRequestBody extends AbstractStructBase
{
    /**
     * The CustomPlaces
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfCustomPlaceLocation
     */
    public $CustomPlaces;

    /**
     * Constructor method for SetCustomPlaceRequestBody.
     *
     * @uses SetCustomPlaceRequestBody::setCustomPlaces()
     *
     * @param \ArrayType\ArrayOfCustomPlaceLocation $customPlaces
     */
    public function __construct(\ArrayType\ArrayOfCustomPlaceLocation $customPlaces = null)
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
     * @return \ArrayType\ArrayOfCustomPlaceLocation|null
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
     * @param \ArrayType\ArrayOfCustomPlaceLocation $customPlaces
     *
     * @return \StructType\SetCustomPlaceRequestBody
     */
    public function setCustomPlaces(\ArrayType\ArrayOfCustomPlaceLocation $customPlaces = null)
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
     * @return \StructType\SetCustomPlaceRequestBody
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
