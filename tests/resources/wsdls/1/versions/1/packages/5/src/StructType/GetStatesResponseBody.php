<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetStatesResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GetStatesResponseBody.
 */
class GetStatesResponseBody extends AbstractStructBase
{
    /**
     * The States
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfStateCountry
     */
    public $States;

    /**
     * Constructor method for GetStatesResponseBody.
     *
     * @uses GetStatesResponseBody::setStates()
     *
     * @param \ArrayType\ArrayOfStateCountry $states
     */
    public function __construct(\ArrayType\ArrayOfStateCountry $states = null)
    {
        $this
            ->setStates($states);
    }

    /**
     * Get States value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfStateCountry|null
     */
    public function getStates()
    {
        return isset($this->States) ? $this->States : null;
    }

    /**
     * Set States value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfStateCountry $states
     *
     * @return \StructType\GetStatesResponseBody
     */
    public function setStates(\ArrayType\ArrayOfStateCountry $states = null)
    {
        if (is_null($states) || (is_array($states) && empty($states))) {
            unset($this->States);
        } else {
            $this->States = $states;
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
     * @return \StructType\GetStatesResponseBody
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
