<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StartJobByNoWaitType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Start a job as soon as possible. | The job shall start without waiting for a specific time or event. This type shall be supported.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class StartJobByNoWaitType extends StartJobType
{
    /**
     * Constructor method for StartJobByNoWaitType.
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
     * @return \Capture\StructType\StartJobByNoWaitType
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
