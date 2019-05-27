<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for VideoFormatsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class VideoFormatsType extends AbstractStructBase
{
    /**
     * The videoFormat
     * Meta informations extracted from the WSDL
     * - ref: bms:videoFormat.
     *
     * @var \Capture\StructType\VideoFormatType
     */
    public $videoFormat;

    /**
     * Constructor method for VideoFormatsType.
     *
     * @uses VideoFormatsType::setVideoFormat()
     *
     * @param \Capture\StructType\VideoFormatType $videoFormat
     */
    public function __construct(\Capture\StructType\VideoFormatType $videoFormat = null)
    {
        $this
            ->setVideoFormat($videoFormat);
    }

    /**
     * Get videoFormat value.
     *
     * @return \Capture\StructType\VideoFormatType|null
     */
    public function getVideoFormat()
    {
        return $this->videoFormat;
    }

    /**
     * Set videoFormat value.
     *
     * @param \Capture\StructType\VideoFormatType $videoFormat
     *
     * @return \Capture\StructType\VideoFormatsType
     */
    public function setVideoFormat(\Capture\StructType\VideoFormatType $videoFormat = null)
    {
        $this->videoFormat = $videoFormat;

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
     * @return \Capture\StructType\VideoFormatsType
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
