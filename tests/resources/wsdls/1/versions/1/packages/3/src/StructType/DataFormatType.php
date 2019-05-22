<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DataFormatType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Characteristics of a data signal, used to carry captioning or ancillary data.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class DataFormatType extends FormatType
{
    /**
     * The captioningFormat
     * Meta informations extracted from the WSDL
     * - documentation: Where captioning data is present, describes the captioning formats and their purpose. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\CaptioningFormatType[]
     */
    public $captioningFormat;
    /**
     * The ancillaryDataFormat
     * Meta informations extracted from the WSDL
     * - documentation: Where ancillary data is present, describes the captioning formats and their purpose. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\AncillaryDataFormatType[]
     */
    public $ancillaryDataFormat;

    /**
     * Constructor method for DataFormatType.
     *
     * @uses DataFormatType::setCaptioningFormat()
     * @uses DataFormatType::setAncillaryDataFormat()
     *
     * @param \Capture\StructType\CaptioningFormatType[]    $captioningFormat
     * @param \Capture\StructType\AncillaryDataFormatType[] $ancillaryDataFormat
     */
    public function __construct(array $captioningFormat = [], array $ancillaryDataFormat = [])
    {
        $this
            ->setCaptioningFormat($captioningFormat)
            ->setAncillaryDataFormat($ancillaryDataFormat);
    }

    /**
     * Get captioningFormat value.
     *
     * @return \Capture\StructType\CaptioningFormatType[]|null
     */
    public function getCaptioningFormat()
    {
        return $this->captioningFormat;
    }

    /**
     * Set captioningFormat value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\CaptioningFormatType[] $captioningFormat
     *
     * @return \Capture\StructType\DataFormatType
     */
    public function setCaptioningFormat(array $captioningFormat = [])
    {
        foreach ($captioningFormat as $dataFormatTypeCaptioningFormatItem) {
            // validation for constraint: itemType
            if (!$dataFormatTypeCaptioningFormatItem instanceof \Capture\StructType\CaptioningFormatType) {
                throw new \InvalidArgumentException(sprintf('The captioningFormat property can only contain items of \Capture\StructType\CaptioningFormatType, "%s" given', is_object($dataFormatTypeCaptioningFormatItem) ? get_class($dataFormatTypeCaptioningFormatItem) : gettype($dataFormatTypeCaptioningFormatItem)), __LINE__);
            }
        }
        $this->captioningFormat = $captioningFormat;

        return $this;
    }

    /**
     * Add item to captioningFormat value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\CaptioningFormatType $item
     *
     * @return \Capture\StructType\DataFormatType
     */
    public function addToCaptioningFormat(\Capture\StructType\CaptioningFormatType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\CaptioningFormatType) {
            throw new \InvalidArgumentException(sprintf('The captioningFormat property can only contain items of \Capture\StructType\CaptioningFormatType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->captioningFormat[] = $item;

        return $this;
    }

    /**
     * Get ancillaryDataFormat value.
     *
     * @return \Capture\StructType\AncillaryDataFormatType[]|null
     */
    public function getAncillaryDataFormat()
    {
        return $this->ancillaryDataFormat;
    }

    /**
     * Set ancillaryDataFormat value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\AncillaryDataFormatType[] $ancillaryDataFormat
     *
     * @return \Capture\StructType\DataFormatType
     */
    public function setAncillaryDataFormat(array $ancillaryDataFormat = [])
    {
        foreach ($ancillaryDataFormat as $dataFormatTypeAncillaryDataFormatItem) {
            // validation for constraint: itemType
            if (!$dataFormatTypeAncillaryDataFormatItem instanceof \Capture\StructType\AncillaryDataFormatType) {
                throw new \InvalidArgumentException(sprintf('The ancillaryDataFormat property can only contain items of \Capture\StructType\AncillaryDataFormatType, "%s" given', is_object($dataFormatTypeAncillaryDataFormatItem) ? get_class($dataFormatTypeAncillaryDataFormatItem) : gettype($dataFormatTypeAncillaryDataFormatItem)), __LINE__);
            }
        }
        $this->ancillaryDataFormat = $ancillaryDataFormat;

        return $this;
    }

    /**
     * Add item to ancillaryDataFormat value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\AncillaryDataFormatType $item
     *
     * @return \Capture\StructType\DataFormatType
     */
    public function addToAncillaryDataFormat(\Capture\StructType\AncillaryDataFormatType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\AncillaryDataFormatType) {
            throw new \InvalidArgumentException(sprintf('The ancillaryDataFormat property can only contain items of \Capture\StructType\AncillaryDataFormatType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->ancillaryDataFormat[] = $item;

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
     * @return \Capture\StructType\DataFormatType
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
