<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TimeType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Value used to represent a point in time, such as at what time to start an operation. | One of the elements shall be used. | Required | Element(s) supported.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class TimeType extends AbstractStructBase
{
    /**
     * The timecode
     * Meta informations extracted from the WSDL
     * - documentation: Start time expressed using timecode values compliant with SMPTE ST 12-1. | Mandatory | Mandatory | A SMPTE ST 12-1 timecode value formatted according to the edit decision list grammar specified in SMPTE ST 258.
     * - maxOccurs: 1
     * - minOccurs: 1
     * - pattern: (([0-1][0-9])|([2][0-3])):[0-5][0-9]:[0-5][0-9](([.,])|([:;]))[0-2][0-9].
     *
     * @var string
     */
    public $timecode;
    /**
     * The normalPlayTime
     * Meta informations extracted from the WSDL
     * - documentation: Start time expressed by time of day in the format hh:mm:ss.sss with an optional following time zone indicator. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $normalPlayTime;
    /**
     * The editUnitNumber
     * Meta informations extracted from the WSDL
     * - documentation: Start time expressed as a number of edit units. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\EditUnitNumberType
     */
    public $editUnitNumber;

    /**
     * Constructor method for TimeType.
     *
     * @uses TimeType::setTimecode()
     * @uses TimeType::setNormalPlayTime()
     * @uses TimeType::setEditUnitNumber()
     *
     * @param string                                 $timecode
     * @param string                                 $normalPlayTime
     * @param \Capture\StructType\EditUnitNumberType $editUnitNumber
     */
    public function __construct($timecode = null, $normalPlayTime = null, \Capture\StructType\EditUnitNumberType $editUnitNumber = null)
    {
        $this
            ->setTimecode($timecode)
            ->setNormalPlayTime($normalPlayTime)
            ->setEditUnitNumber($editUnitNumber);
    }

    /**
     * Get timecode value.
     *
     * @return string
     */
    public function getTimecode()
    {
        return $this->timecode;
    }

    /**
     * Set timecode value.
     *
     * @param string $timecode
     *
     * @return \Capture\StructType\TimeType
     */
    public function setTimecode($timecode = null)
    {
        // validation for constraint: pattern
        if (is_scalar($timecode) && !preg_match('/(([0-1][0-9])|([2][0-3])):[0-5][0-9]:[0-5][0-9](([.,])|([:;]))[0-2][0-9]/', $timecode)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a scalar value that matches "(([0-1][0-9])|([2][0-3])):[0-5][0-9]:[0-5][0-9](([.,])|([:;]))[0-2][0-9]", "%s" given', var_export($timecode, true)), __LINE__);
        }
        // validation for constraint: string
        if (!is_null($timecode) && !is_string($timecode)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($timecode)), __LINE__);
        }
        $this->timecode = $timecode;

        return $this;
    }

    /**
     * Get normalPlayTime value.
     *
     * @return string
     */
    public function getNormalPlayTime()
    {
        return $this->normalPlayTime;
    }

    /**
     * Set normalPlayTime value.
     *
     * @param string $normalPlayTime
     *
     * @return \Capture\StructType\TimeType
     */
    public function setNormalPlayTime($normalPlayTime = null)
    {
        // validation for constraint: string
        if (!is_null($normalPlayTime) && !is_string($normalPlayTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($normalPlayTime)), __LINE__);
        }
        $this->normalPlayTime = $normalPlayTime;

        return $this;
    }

    /**
     * Get editUnitNumber value.
     *
     * @return \Capture\StructType\EditUnitNumberType
     */
    public function getEditUnitNumber()
    {
        return $this->editUnitNumber;
    }

    /**
     * Set editUnitNumber value.
     *
     * @param \Capture\StructType\EditUnitNumberType $editUnitNumber
     *
     * @return \Capture\StructType\TimeType
     */
    public function setEditUnitNumber(\Capture\StructType\EditUnitNumberType $editUnitNumber = null)
    {
        $this->editUnitNumber = $editUnitNumber;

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
     * @return \Capture\StructType\TimeType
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
