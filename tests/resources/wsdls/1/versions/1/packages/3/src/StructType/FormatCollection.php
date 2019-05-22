<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for formatCollection StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class FormatCollection extends AbstractStructBase
{
    /**
     * The videoFormat
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - ref: bms:videoFormat.
     *
     * @var \Capture\StructType\VideoFormatType
     */
    public $videoFormat;
    /**
     * The audioFormat
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - ref: bms:audioFormat.
     *
     * @var \Capture\StructType\AudioFormatType
     */
    public $audioFormat;
    /**
     * The dataFormat
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - ref: bms:dataFormat.
     *
     * @var \Capture\StructType\DataFormatType
     */
    public $dataFormat;
    /**
     * The containerFormat
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - ref: bms:containerFormat.
     *
     * @var \Capture\StructType\ContainerFormatType
     */
    public $containerFormat;

    /**
     * Constructor method for formatCollection.
     *
     * @uses FormatCollection::setVideoFormat()
     * @uses FormatCollection::setAudioFormat()
     * @uses FormatCollection::setDataFormat()
     * @uses FormatCollection::setContainerFormat()
     *
     * @param \Capture\StructType\VideoFormatType     $videoFormat
     * @param \Capture\StructType\AudioFormatType     $audioFormat
     * @param \Capture\StructType\DataFormatType      $dataFormat
     * @param \Capture\StructType\ContainerFormatType $containerFormat
     */
    public function __construct(\Capture\StructType\VideoFormatType $videoFormat = null, \Capture\StructType\AudioFormatType $audioFormat = null, \Capture\StructType\DataFormatType $dataFormat = null, \Capture\StructType\ContainerFormatType $containerFormat = null)
    {
        $this
            ->setVideoFormat($videoFormat)
            ->setAudioFormat($audioFormat)
            ->setDataFormat($dataFormat)
            ->setContainerFormat($containerFormat);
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
     * @return \Capture\StructType\FormatCollection
     */
    public function setVideoFormat(\Capture\StructType\VideoFormatType $videoFormat = null)
    {
        $this->videoFormat = $videoFormat;

        return $this;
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
     * @return \Capture\StructType\FormatCollection
     */
    public function setAudioFormat(\Capture\StructType\AudioFormatType $audioFormat = null)
    {
        $this->audioFormat = $audioFormat;

        return $this;
    }

    /**
     * Get dataFormat value.
     *
     * @return \Capture\StructType\DataFormatType|null
     */
    public function getDataFormat()
    {
        return $this->dataFormat;
    }

    /**
     * Set dataFormat value.
     *
     * @param \Capture\StructType\DataFormatType $dataFormat
     *
     * @return \Capture\StructType\FormatCollection
     */
    public function setDataFormat(\Capture\StructType\DataFormatType $dataFormat = null)
    {
        $this->dataFormat = $dataFormat;

        return $this;
    }

    /**
     * Get containerFormat value.
     *
     * @return \Capture\StructType\ContainerFormatType|null
     */
    public function getContainerFormat()
    {
        return $this->containerFormat;
    }

    /**
     * Set containerFormat value.
     *
     * @param \Capture\StructType\ContainerFormatType $containerFormat
     *
     * @return \Capture\StructType\FormatCollection
     */
    public function setContainerFormat(\Capture\StructType\ContainerFormatType $containerFormat = null)
    {
        $this->containerFormat = $containerFormat;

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
     * @return \Capture\StructType\FormatCollection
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
