<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StopProcessByDurationType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Total duration of the real time process. | A real time process shall stop once the specified duration has elapsed.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class StopProcessByDurationType extends StopProcessType
{
    /**
     * The duration
     * Meta informations extracted from the WSDL
     * - documentation: Total required duration of the real-time process. | Required | Kind of duration supprted. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\DurationType
     */
    public $duration;

    /**
     * Constructor method for StopProcessByDurationType.
     *
     * @uses StopProcessByDurationType::setDuration()
     *
     * @param \Capture\StructType\DurationType $duration
     */
    public function __construct(\Capture\StructType\DurationType $duration = null)
    {
        $this
            ->setDuration($duration);
    }

    /**
     * Get duration value.
     *
     * @return \Capture\StructType\DurationType
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * Set duration value.
     *
     * @param \Capture\StructType\DurationType $duration
     *
     * @return \Capture\StructType\StopProcessByDurationType
     */
    public function setDuration(\Capture\StructType\DurationType $duration = null)
    {
        $this->duration = $duration;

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
     * @return \Capture\StructType\StopProcessByDurationType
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
