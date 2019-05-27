<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StartJobByLatestType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Start the job as close as possible to the defined start process time.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class StartJobByLatestType extends StartJobType
{
    /**
     * Constructor method for StartJobByLatestType.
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
     * @return \Capture\StructType\StartJobByLatestType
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
