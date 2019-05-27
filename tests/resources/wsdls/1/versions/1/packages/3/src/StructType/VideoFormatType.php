<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for VideoFormatType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Characteristics of a video signal. See 'videoFormat' in EBU Tech 3293 for more information.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class VideoFormatType extends FormatType
{
    /**
     * The displayWidth
     * Meta informations extracted from the WSDL
     * - documentation: Width of the image or picture. Used as numerator to define the aspect ratio for video content. See 'width' in EBU Tech 3293 for more information. | Required | Whether on request, it must be present, may be interpreted or is not
     * applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\LengthType
     */
    public $displayWidth;
    /**
     * The displayHeight
     * Meta informations extracted from the WSDL
     * - documentation: Height of the image or picture. Used as denominator to define the aspect ratio for video content. See 'height' in EBU Tech 3293 for more information. | Required | Whether on request, it must be present, may be interpreted or is not
     * applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\LengthType
     */
    public $displayHeight;
    /**
     * The frameRate
     * Meta informations extracted from the WSDL
     * - documentation: Frame rate for the video content, measured in frames/second. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\RationalType
     */
    public $frameRate;
    /**
     * The aspectRatio
     * Meta informations extracted from the WSDL
     * - documentation: Ratio of the picture (the width by the height), for instance '4:3' or '16:9' (rational). The format of the aspect ratio is specified in the format attributes. See 'aspectRatio' in EBU Tech 3293 for more information. | Required |
     * Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\RationalType
     */
    public $aspectRatio;
    /**
     * The videoEncoding
     * Meta informations extracted from the WSDL
     * - documentation: Defines the encoding parameters of the resource (e.g. H264) for a video channel. See 'videoEncoding' in EBU Tech 3293 for more information. | Required | Whether on request, it must be present, may be interpreted or is not applicable.
     * | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\CodecType
     */
    public $videoEncoding;
    /**
     * The videoTrack
     * Meta informations extracted from the WSDL
     * - documentation: Definition of the video tracks in the source. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\BMTrackType[]
     */
    public $videoTrack;
    /**
     * The bitRate
     * Meta informations extracted from the WSDL
     * - documentation: Number of bits at which the video is encoded, measured in bits per second. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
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
     * The lines
     * Meta informations extracted from the WSDL
     * - documentation: Number of scanning lines in the image, also known as resolution height. For example, 1080, 720, 576 etc.. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $lines;
    /**
     * The scanningFormat
     * Meta informations extracted from the WSDL
     * - documentation: Whether the image is presented using interlaced or progressive scanning. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $scanningFormat;
    /**
     * The scanningOrder
     * Meta informations extracted from the WSDL
     * - documentation: Whether the fields are ordered top (upper) or bottom (lower) field first in video stream encoding order. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $scanningOrder;
    /**
     * The noiseFilter
     * Meta informations extracted from the WSDL
     * - documentation: Whether noise was removed from the signal. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $noiseFilter;

    /**
     * Constructor method for VideoFormatType.
     *
     * @uses VideoFormatType::setDisplayWidth()
     * @uses VideoFormatType::setDisplayHeight()
     * @uses VideoFormatType::setFrameRate()
     * @uses VideoFormatType::setAspectRatio()
     * @uses VideoFormatType::setVideoEncoding()
     * @uses VideoFormatType::setVideoTrack()
     * @uses VideoFormatType::setBitRate()
     * @uses VideoFormatType::setBitRateMode()
     * @uses VideoFormatType::setLines()
     * @uses VideoFormatType::setScanningFormat()
     * @uses VideoFormatType::setScanningOrder()
     * @uses VideoFormatType::setNoiseFilter()
     *
     * @param \Capture\StructType\LengthType    $displayWidth
     * @param \Capture\StructType\LengthType    $displayHeight
     * @param \Capture\StructType\RationalType  $frameRate
     * @param \Capture\StructType\RationalType  $aspectRatio
     * @param \Capture\StructType\CodecType     $videoEncoding
     * @param \Capture\StructType\BMTrackType[] $videoTrack
     * @param int                               $bitRate
     * @param string                            $bitRateMode
     * @param int                               $lines
     * @param string                            $scanningFormat
     * @param string                            $scanningOrder
     * @param bool                              $noiseFilter
     */
    public function __construct(\Capture\StructType\LengthType $displayWidth = null, \Capture\StructType\LengthType $displayHeight = null, \Capture\StructType\RationalType $frameRate = null, \Capture\StructType\RationalType $aspectRatio = null, \Capture\StructType\CodecType $videoEncoding = null, array $videoTrack = [], $bitRate = null, $bitRateMode = null, $lines = null, $scanningFormat = null, $scanningOrder = null, $noiseFilter = null)
    {
        $this
            ->setDisplayWidth($displayWidth)
            ->setDisplayHeight($displayHeight)
            ->setFrameRate($frameRate)
            ->setAspectRatio($aspectRatio)
            ->setVideoEncoding($videoEncoding)
            ->setVideoTrack($videoTrack)
            ->setBitRate($bitRate)
            ->setBitRateMode($bitRateMode)
            ->setLines($lines)
            ->setScanningFormat($scanningFormat)
            ->setScanningOrder($scanningOrder)
            ->setNoiseFilter($noiseFilter);
    }

    /**
     * Get displayWidth value.
     *
     * @return \Capture\StructType\LengthType|null
     */
    public function getDisplayWidth()
    {
        return $this->displayWidth;
    }

    /**
     * Set displayWidth value.
     *
     * @param \Capture\StructType\LengthType $displayWidth
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setDisplayWidth(\Capture\StructType\LengthType $displayWidth = null)
    {
        $this->displayWidth = $displayWidth;

        return $this;
    }

    /**
     * Get displayHeight value.
     *
     * @return \Capture\StructType\LengthType|null
     */
    public function getDisplayHeight()
    {
        return $this->displayHeight;
    }

    /**
     * Set displayHeight value.
     *
     * @param \Capture\StructType\LengthType $displayHeight
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setDisplayHeight(\Capture\StructType\LengthType $displayHeight = null)
    {
        $this->displayHeight = $displayHeight;

        return $this;
    }

    /**
     * Get frameRate value.
     *
     * @return \Capture\StructType\RationalType|null
     */
    public function getFrameRate()
    {
        return $this->frameRate;
    }

    /**
     * Set frameRate value.
     *
     * @param \Capture\StructType\RationalType $frameRate
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setFrameRate(\Capture\StructType\RationalType $frameRate = null)
    {
        $this->frameRate = $frameRate;

        return $this;
    }

    /**
     * Get aspectRatio value.
     *
     * @return \Capture\StructType\RationalType|null
     */
    public function getAspectRatio()
    {
        return $this->aspectRatio;
    }

    /**
     * Set aspectRatio value.
     *
     * @param \Capture\StructType\RationalType $aspectRatio
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setAspectRatio(\Capture\StructType\RationalType $aspectRatio = null)
    {
        $this->aspectRatio = $aspectRatio;

        return $this;
    }

    /**
     * Get videoEncoding value.
     *
     * @return \Capture\StructType\CodecType|null
     */
    public function getVideoEncoding()
    {
        return $this->videoEncoding;
    }

    /**
     * Set videoEncoding value.
     *
     * @param \Capture\StructType\CodecType $videoEncoding
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setVideoEncoding(\Capture\StructType\CodecType $videoEncoding = null)
    {
        $this->videoEncoding = $videoEncoding;

        return $this;
    }

    /**
     * Get videoTrack value.
     *
     * @return \Capture\StructType\BMTrackType[]|null
     */
    public function getVideoTrack()
    {
        return $this->videoTrack;
    }

    /**
     * Set videoTrack value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMTrackType[] $videoTrack
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setVideoTrack(array $videoTrack = [])
    {
        foreach ($videoTrack as $videoFormatTypeVideoTrackItem) {
            // validation for constraint: itemType
            if (!$videoFormatTypeVideoTrackItem instanceof \Capture\StructType\BMTrackType) {
                throw new \InvalidArgumentException(sprintf('The videoTrack property can only contain items of \Capture\StructType\BMTrackType, "%s" given', is_object($videoFormatTypeVideoTrackItem) ? get_class($videoFormatTypeVideoTrackItem) : gettype($videoFormatTypeVideoTrackItem)), __LINE__);
            }
        }
        $this->videoTrack = $videoTrack;

        return $this;
    }

    /**
     * Add item to videoTrack value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMTrackType $item
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function addToVideoTrack(\Capture\StructType\BMTrackType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\BMTrackType) {
            throw new \InvalidArgumentException(sprintf('The videoTrack property can only contain items of \Capture\StructType\BMTrackType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->videoTrack[] = $item;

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
     * @return \Capture\StructType\VideoFormatType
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
     * @return \Capture\StructType\VideoFormatType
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
     * Get lines value.
     *
     * @return int|null
     */
    public function getLines()
    {
        return $this->lines;
    }

    /**
     * Set lines value.
     *
     * @param int $lines
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setLines($lines = null)
    {
        // validation for constraint: int
        if (!is_null($lines) && !is_numeric($lines)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($lines)), __LINE__);
        }
        $this->lines = $lines;

        return $this;
    }

    /**
     * Get scanningFormat value.
     *
     * @return string|null
     */
    public function getScanningFormat()
    {
        return $this->scanningFormat;
    }

    /**
     * Set scanningFormat value.
     *
     * @uses \Capture\EnumType\ScanningFormatType::valueIsValid()
     * @uses \Capture\EnumType\ScanningFormatType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $scanningFormat
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setScanningFormat($scanningFormat = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\ScanningFormatType::valueIsValid($scanningFormat)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $scanningFormat, implode(', ', \Capture\EnumType\ScanningFormatType::getValidValues())), __LINE__);
        }
        $this->scanningFormat = $scanningFormat;

        return $this;
    }

    /**
     * Get scanningOrder value.
     *
     * @return string|null
     */
    public function getScanningOrder()
    {
        return $this->scanningOrder;
    }

    /**
     * Set scanningOrder value.
     *
     * @uses \Capture\EnumType\ScanningOrderType::valueIsValid()
     * @uses \Capture\EnumType\ScanningOrderType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $scanningOrder
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setScanningOrder($scanningOrder = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\ScanningOrderType::valueIsValid($scanningOrder)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $scanningOrder, implode(', ', \Capture\EnumType\ScanningOrderType::getValidValues())), __LINE__);
        }
        $this->scanningOrder = $scanningOrder;

        return $this;
    }

    /**
     * Get noiseFilter value.
     *
     * @return bool|null
     */
    public function getNoiseFilter()
    {
        return $this->noiseFilter;
    }

    /**
     * Set noiseFilter value.
     *
     * @param bool $noiseFilter
     *
     * @return \Capture\StructType\VideoFormatType
     */
    public function setNoiseFilter($noiseFilter = null)
    {
        $this->noiseFilter = $noiseFilter;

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
     * @return \Capture\StructType\VideoFormatType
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
