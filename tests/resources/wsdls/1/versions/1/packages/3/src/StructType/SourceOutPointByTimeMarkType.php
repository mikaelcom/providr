<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SourceOutPointByTimeMarkType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Source "Out" point specified by a position in the capture source essence.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class SourceOutPointByTimeMarkType extends SourceOutPointType
{
    /**
     * The timeMark
     * Meta informations extracted from the WSDL
     * - documentation: Source "Out" point specified by a timecode or similar time mark. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\TimeType
     */
    public $timeMark;

    /**
     * Constructor method for SourceOutPointByTimeMarkType.
     *
     * @uses SourceOutPointByTimeMarkType::setTimeMark()
     *
     * @param \Capture\StructType\TimeType $timeMark
     */
    public function __construct(\Capture\StructType\TimeType $timeMark = null)
    {
        $this
            ->setTimeMark($timeMark);
    }

    /**
     * Get timeMark value.
     *
     * @return \Capture\StructType\TimeType
     */
    public function getTimeMark()
    {
        return $this->timeMark;
    }

    /**
     * Set timeMark value.
     *
     * @param \Capture\StructType\TimeType $timeMark
     *
     * @return \Capture\StructType\SourceOutPointByTimeMarkType
     */
    public function setTimeMark(\Capture\StructType\TimeType $timeMark = null)
    {
        $this->timeMark = $timeMark;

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
     * @return \Capture\StructType\SourceOutPointByTimeMarkType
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
