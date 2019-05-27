<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StartJobType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Kinds of time when a job is required to start. | One of the following types shall be used. StartJobByNoWaitType shall be supported. | Required | Supported start job types.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class StartJobType extends AbstractStructBase
{
    /**
     * Constructor method for StartJobType.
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
     * @return \Capture\StructType\StartJobType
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
