<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DurationType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Measure of the duration of an operation or item of content. | One of the elements shall be used. | Required | Element(s) supported.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class DurationType extends AbstractStructBase
{
    /**
     * The timecode
     * Meta informations extracted from the WSDL
     * - documentation: Duration of AV content in a timecode-like format (e.g. SMPTE ST 12-1) as defined in EBU Tech 3293. | This kind of duration shall be used only where an exact time can be calculated from the timecode value. For example, it is not
     * appropriate for NTSC systems. | Mandatory | Mandatory | A representation of AV duration as a SMPTE timecode-like value, with an upper bound of 99 hours rather than 23 hours.
     * - maxOccurs: 1
     * - minOccurs: 1
     * - pattern: [0-9][0-9]:[0-5][0-9]:[0-5][0-9](([.,])|([:;]))[0-2][0-9].
     *
     * @var string
     */
    public $timecode;
    /**
     * The normalPlayTime
     * Meta informations extracted from the WSDL
     * - documentation: A duration expressed using usual time representation as in RFC 2326 and ISO 8601 (e.g.:PT1H31M25.152S) | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $normalPlayTime;
    /**
     * The editUnitNumber
     * Meta informations extracted from the WSDL
     * - documentation: A duration expressed as a number of edit units, as defined in EBU Tech 3293. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\EditUnitNumberType
     */
    public $editUnitNumber;

    /**
     * Constructor method for DurationType.
     *
     * @uses DurationType::setTimecode()
     * @uses DurationType::setNormalPlayTime()
     * @uses DurationType::setEditUnitNumber()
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
     * @return \Capture\StructType\DurationType
     */
    public function setTimecode($timecode = null)
    {
        // validation for constraint: pattern
        if (is_scalar($timecode) && !preg_match('/[0-9][0-9]:[0-5][0-9]:[0-5][0-9](([.,])|([:;]))[0-2][0-9]/', $timecode)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a scalar value that matches "[0-9][0-9]:[0-5][0-9]:[0-5][0-9](([.,])|([:;]))[0-2][0-9]", "%s" given', var_export($timecode, true)), __LINE__);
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
     * @return \Capture\StructType\DurationType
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
     * @return \Capture\StructType\DurationType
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
     * @return \Capture\StructType\DurationType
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
