<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AvoidFavorResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:AvoidFavorResponseBody.
 */
class AvoidFavorResponseBody extends AbstractStructBase
{
    /**
     * The AvoidFavorList
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfAvoidFavor
     */
    public $AvoidFavorList;

    /**
     * Constructor method for AvoidFavorResponseBody.
     *
     * @uses AvoidFavorResponseBody::setAvoidFavorList()
     *
     * @param \ArrayType\ArrayOfAvoidFavor $avoidFavorList
     */
    public function __construct(\ArrayType\ArrayOfAvoidFavor $avoidFavorList = null)
    {
        $this
            ->setAvoidFavorList($avoidFavorList);
    }

    /**
     * Get AvoidFavorList value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfAvoidFavor|null
     */
    public function getAvoidFavorList()
    {
        return isset($this->AvoidFavorList) ? $this->AvoidFavorList : null;
    }

    /**
     * Set AvoidFavorList value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfAvoidFavor $avoidFavorList
     *
     * @return \StructType\AvoidFavorResponseBody
     */
    public function setAvoidFavorList(\ArrayType\ArrayOfAvoidFavor $avoidFavorList = null)
    {
        if (is_null($avoidFavorList) || (is_array($avoidFavorList) && empty($avoidFavorList))) {
            unset($this->AvoidFavorList);
        } else {
            $this->AvoidFavorList = $avoidFavorList;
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
     * @return \StructType\AvoidFavorResponseBody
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
