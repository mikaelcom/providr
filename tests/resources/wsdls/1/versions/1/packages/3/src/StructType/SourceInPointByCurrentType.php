<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SourceInPointByCurrentType StructType
 * Meta informations extracted from the WSDL
 * - documentation: The current position of the capture source used as the source "In" point.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class SourceInPointByCurrentType extends SourceInPointType
{
    /**
     * Constructor method for SourceInPointByCurrentType.
     */
    public function __construct()
    {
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
     * @return \Capture\StructType\SourceInPointByCurrentType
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
