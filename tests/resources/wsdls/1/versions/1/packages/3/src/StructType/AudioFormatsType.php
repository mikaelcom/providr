<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AudioFormatsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class AudioFormatsType extends AbstractStructBase
{
    /**
     * The audioFormat
     * Meta informations extracted from the WSDL
     * - ref: bms:audioFormat.
     *
     * @var \Capture\StructType\AudioFormatType
     */
    public $audioFormat;

    /**
     * Constructor method for AudioFormatsType.
     *
     * @uses AudioFormatsType::setAudioFormat()
     *
     * @param \Capture\StructType\AudioFormatType $audioFormat
     */
    public function __construct(\Capture\StructType\AudioFormatType $audioFormat = null)
    {
        $this
            ->setAudioFormat($audioFormat);
    }

    /**
     * Get audioFormat value.
     *
     * @return \Capture\StructType\AudioFormatType|null
     */
    public function getAudioFormat()
    {
        return $this->audioFormat;
    }

    /**
     * Set audioFormat value.
     *
     * @param \Capture\StructType\AudioFormatType $audioFormat
     *
     * @return \Capture\StructType\AudioFormatsType
     */
    public function setAudioFormat(\Capture\StructType\AudioFormatType $audioFormat = null)
    {
        $this->audioFormat = $audioFormat;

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
     * @return \Capture\StructType\AudioFormatsType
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
