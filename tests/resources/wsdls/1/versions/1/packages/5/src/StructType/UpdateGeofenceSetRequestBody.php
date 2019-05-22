<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for UpdateGeofenceSetRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:UpdateGeofenceSetRequestBody.
 */
class UpdateGeofenceSetRequestBody extends AddGeofenceSetRequestBody
{
    /**
     * The FenceSet
     * Meta informations extracted from the WSDL
     * - nillable: true.
     *
     * @var mixed
     */
    public $FenceSet;

    /**
     * Constructor method for UpdateGeofenceSetRequestBody.
     *
     * @uses UpdateGeofenceSetRequestBody::setFenceSet()
     *
     * @param mixed $fenceSet
     */
    public function __construct($fenceSet = null)
    {
        $this
            ->setFenceSet($fenceSet);
    }

    /**
     * Get FenceSet value.
     *
     * @return mixed|null
     */
    public function getFenceSet()
    {
        return $this->FenceSet;
    }

    /**
     * Set FenceSet value.
     *
     * @param mixed $fenceSet
     *
     * @return \StructType\UpdateGeofenceSetRequestBody
     */
    public function setFenceSet($fenceSet = null)
    {
        $this->FenceSet = $fenceSet;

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
     * @return \StructType\UpdateGeofenceSetRequestBody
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
