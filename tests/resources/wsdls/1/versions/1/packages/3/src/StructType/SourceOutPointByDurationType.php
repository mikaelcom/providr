<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SourceOutPointByDurationType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Source "Out" point specified by the total duration of material to capture.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class SourceOutPointByDurationType extends SourceOutPointType
{
    /**
     * The duration
     * Meta informations extracted from the WSDL
     * - documentation: Total duration of material to capture, specified by timecode, real time or number of edit units. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\DurationType
     */
    public $duration;

    /**
     * Constructor method for SourceOutPointByDurationType.
     *
     * @uses SourceOutPointByDurationType::setDuration()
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
     * @return \Capture\StructType\SourceOutPointByDurationType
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
     * @return \Capture\StructType\SourceOutPointByDurationType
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
