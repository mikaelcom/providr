<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SourceOutPointByOpenEndType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Source "Out" point is not specified and capture continues indefinitely until stop command (manageJobRequest) is received.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class SourceOutPointByOpenEndType extends SourceOutPointType
{
    /**
     * Constructor method for SourceOutPointByOpenEndType.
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
     * @return \Capture\StructType\SourceOutPointByOpenEndType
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
