<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StopProcessType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Kind of time, time code, or event information used to stop a real-time process, such as a capture process. | One of the following types shall be used. StopProcessByServiceDefinedTimeType shall be supported. | Required | Supported
 * stop process types.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class StopProcessType extends AbstractStructBase
{
    /**
     * Constructor method for StopProcessType.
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
     * @return \Capture\StructType\StopProcessType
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
