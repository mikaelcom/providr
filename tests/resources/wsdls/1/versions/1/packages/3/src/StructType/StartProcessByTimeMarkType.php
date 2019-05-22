<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StartProcessByTimeMarkType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Provides a video or audio stream time mark value to indicate the required start of a real-time process.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class StartProcessByTimeMarkType extends StartProcessType
{
    /**
     * The timeMark
     * Meta informations extracted from the WSDL
     * - documentation: A video and audio time point reference. | The time reference shall be defined according to EBU Tech 3295. For example, SMPTE ST 12-1 time code. | Required | Kinds of time mark the service supports. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\TimeType
     */
    public $timeMark;

    /**
     * Constructor method for StartProcessByTimeMarkType.
     *
     * @uses StartProcessByTimeMarkType::setTimeMark()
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
     * @return \Capture\StructType\StartProcessByTimeMarkType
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
     * @return \Capture\StructType\StartProcessByTimeMarkType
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
