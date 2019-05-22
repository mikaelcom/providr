<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AudioFormatType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Characteristics of an audio signal. See 'audioFormat' in EBU Tech 3293 for more information.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class AudioFormatType extends FormatType
{
    /**
     * The samplingRate
     * Meta informations extracted from the WSDL
     * - documentation: Audio sampling rate that defines the number of samples per second taken from the continuous audio signal, and it is expressed in Hertz. | Required | Whether on request, it must be present, may be interpreted or is not applicable. |
     * Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var float
     */
    public $samplingRate;
    /**
     * The audioEncoding
     * Meta informations extracted from the WSDL
     * - documentation: Defines the audio compression format of the resource (e.g. AAC) for an audio channel. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\CodecType
     */
    public $audioEncoding;
    /**
     * The trackConfiguration
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TrackConfiguration
     */
    public $trackConfiguration;
    /**
     * The audioTrack
     * Meta informations extracted from the WSDL
     * - documentation: Definition of audio tracks in the source. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\BMTrackType[]
     */
    public $audioTrack;
    /**
     * The channels
     * Meta informations extracted from the WSDL
     * - documentation: Number of channels used for the source recording. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $channels;
    /**
     * The bitRate
     * Meta informations extracted from the WSDL
     * - documentation: Number of bits at which the audio is encoded, measured in bits per second. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $bitRate;
    /**
     * The bitRateMode
     * Meta informations extracted from the WSDL
     * - documentation: Type of bitrate, either constant or variable. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $bitRateMode;
    /**
     * The sampleSize
     * Meta informations extracted from the WSDL
     * - documentation: Sample size for the recording, e.g. 16- or 24-bits per sample. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $sampleSize;
    /**
     * The sampleType
     * Meta informations extracted from the WSDL
     * - documentation: Whether the samples are represented as integer or floating point values. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $sampleType;

    /**
     * Constructor method for AudioFormatType.
     *
     * @uses AudioFormatType::setSamplingRate()
     * @uses AudioFormatType::setAudioEncoding()
     * @uses AudioFormatType::setTrackConfiguration()
     * @uses AudioFormatType::setAudioTrack()
     * @uses AudioFormatType::setChannels()
     * @uses AudioFormatType::setBitRate()
     * @uses AudioFormatType::setBitRateMode()
     * @uses AudioFormatType::setSampleSize()
     * @uses AudioFormatType::setSampleType()
     *
     * @param float                                  $samplingRate
     * @param \Capture\StructType\CodecType          $audioEncoding
     * @param \Capture\StructType\TrackConfiguration $trackConfiguration
     * @param \Capture\StructType\BMTrackType[]      $audioTrack
     * @param int                                    $channels
     * @param int                                    $bitRate
     * @param string                                 $bitRateMode
     * @param int                                    $sampleSize
     * @param string                                 $sampleType
     */
    public function __construct($samplingRate = null, \Capture\StructType\CodecType $audioEncoding = null, \Capture\StructType\TrackConfiguration $trackConfiguration = null, array $audioTrack = [], $channels = null, $bitRate = null, $bitRateMode = null, $sampleSize = null, $sampleType = null)
    {
        $this
            ->setSamplingRate($samplingRate)
            ->setAudioEncoding($audioEncoding)
            ->setTrackConfiguration($trackConfiguration)
            ->setAudioTrack($audioTrack)
            ->setChannels($channels)
            ->setBitRate($bitRate)
            ->setBitRateMode($bitRateMode)
            ->setSampleSize($sampleSize)
            ->setSampleType($sampleType);
    }

    /**
     * Get samplingRate value.
     *
     * @return float|null
     */
    public function getSamplingRate()
    {
        return $this->samplingRate;
    }

    /**
     * Set samplingRate value.
     *
     * @param float $samplingRate
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setSamplingRate($samplingRate = null)
    {
        $this->samplingRate = $samplingRate;

        return $this;
    }

    /**
     * Get audioEncoding value.
     *
     * @return \Capture\StructType\CodecType|null
     */
    public function getAudioEncoding()
    {
        return $this->audioEncoding;
    }

    /**
     * Set audioEncoding value.
     *
     * @param \Capture\StructType\CodecType $audioEncoding
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setAudioEncoding(\Capture\StructType\CodecType $audioEncoding = null)
    {
        $this->audioEncoding = $audioEncoding;

        return $this;
    }

    /**
     * Get trackConfiguration value.
     *
     * @return \Capture\StructType\TrackConfiguration|null
     */
    public function getTrackConfiguration()
    {
        return $this->trackConfiguration;
    }

    /**
     * Set trackConfiguration value.
     *
     * @param \Capture\StructType\TrackConfiguration $trackConfiguration
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setTrackConfiguration(\Capture\StructType\TrackConfiguration $trackConfiguration = null)
    {
        $this->trackConfiguration = $trackConfiguration;

        return $this;
    }

    /**
     * Get audioTrack value.
     *
     * @return \Capture\StructType\BMTrackType[]|null
     */
    public function getAudioTrack()
    {
        return $this->audioTrack;
    }

    /**
     * Set audioTrack value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMTrackType[] $audioTrack
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setAudioTrack(array $audioTrack = [])
    {
        foreach ($audioTrack as $audioFormatTypeAudioTrackItem) {
            // validation for constraint: itemType
            if (!$audioFormatTypeAudioTrackItem instanceof \Capture\StructType\BMTrackType) {
                throw new \InvalidArgumentException(sprintf('The audioTrack property can only contain items of \Capture\StructType\BMTrackType, "%s" given', is_object($audioFormatTypeAudioTrackItem) ? get_class($audioFormatTypeAudioTrackItem) : gettype($audioFormatTypeAudioTrackItem)), __LINE__);
            }
        }
        $this->audioTrack = $audioTrack;

        return $this;
    }

    /**
     * Add item to audioTrack value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMTrackType $item
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function addToAudioTrack(\Capture\StructType\BMTrackType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\BMTrackType) {
            throw new \InvalidArgumentException(sprintf('The audioTrack property can only contain items of \Capture\StructType\BMTrackType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->audioTrack[] = $item;

        return $this;
    }

    /**
     * Get channels value.
     *
     * @return int|null
     */
    public function getChannels()
    {
        return $this->channels;
    }

    /**
     * Set channels value.
     *
     * @param int $channels
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setChannels($channels = null)
    {
        // validation for constraint: int
        if (!is_null($channels) && !is_numeric($channels)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($channels)), __LINE__);
        }
        $this->channels = $channels;

        return $this;
    }

    /**
     * Get bitRate value.
     *
     * @return int|null
     */
    public function getBitRate()
    {
        return $this->bitRate;
    }

    /**
     * Set bitRate value.
     *
     * @param int $bitRate
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setBitRate($bitRate = null)
    {
        // validation for constraint: int
        if (!is_null($bitRate) && !is_numeric($bitRate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($bitRate)), __LINE__);
        }
        $this->bitRate = $bitRate;

        return $this;
    }

    /**
     * Get bitRateMode value.
     *
     * @return string|null
     */
    public function getBitRateMode()
    {
        return $this->bitRateMode;
    }

    /**
     * Set bitRateMode value.
     *
     * @uses \Capture\EnumType\BitRateModeType::valueIsValid()
     * @uses \Capture\EnumType\BitRateModeType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $bitRateMode
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setBitRateMode($bitRateMode = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\BitRateModeType::valueIsValid($bitRateMode)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $bitRateMode, implode(', ', \Capture\EnumType\BitRateModeType::getValidValues())), __LINE__);
        }
        $this->bitRateMode = $bitRateMode;

        return $this;
    }

    /**
     * Get sampleSize value.
     *
     * @return int|null
     */
    public function getSampleSize()
    {
        return $this->sampleSize;
    }

    /**
     * Set sampleSize value.
     *
     * @param int $sampleSize
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setSampleSize($sampleSize = null)
    {
        // validation for constraint: int
        if (!is_null($sampleSize) && !is_numeric($sampleSize)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($sampleSize)), __LINE__);
        }
        $this->sampleSize = $sampleSize;

        return $this;
    }

    /**
     * Get sampleType value.
     *
     * @return string|null
     */
    public function getSampleType()
    {
        return $this->sampleType;
    }

    /**
     * Set sampleType value.
     *
     * @uses \Capture\EnumType\AudioSampleType::valueIsValid()
     * @uses \Capture\EnumType\AudioSampleType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $sampleType
     *
     * @return \Capture\StructType\AudioFormatType
     */
    public function setSampleType($sampleType = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\AudioSampleType::valueIsValid($sampleType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $sampleType, implode(', ', \Capture\EnumType\AudioSampleType::getValidValues())), __LINE__);
        }
        $this->sampleType = $sampleType;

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
     * @return \Capture\StructType\AudioFormatType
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
