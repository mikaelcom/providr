<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StartJobByTimeType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Provides a time when the job should start.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class StartJobByTimeType extends StartJobType
{
    /**
     * The time
     * Meta informations extracted from the WSDL
     * - documentation: Time when the job should start. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $time;

    /**
     * Constructor method for StartJobByTimeType.
     *
     * @uses StartJobByTimeType::setTime()
     *
     * @param string $time
     */
    public function __construct($time = null)
    {
        $this
            ->setTime($time);
    }

    /**
     * Get time value.
     *
     * @return string
     */
    public function getTime()
    {
        return $this->time;
    }

    /**
     * Set time value.
     *
     * @param string $time
     *
     * @return \Capture\StructType\StartJobByTimeType
     */
    public function setTime($time = null)
    {
        // validation for constraint: string
        if (!is_null($time) && !is_string($time)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($time)), __LINE__);
        }
        $this->time = $time;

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
     * @return \Capture\StructType\StartJobByTimeType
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
