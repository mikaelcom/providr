<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMContentFormatsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BMContentFormatsType extends AbstractStructBase
{
    /**
     * The bmContentFormat
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 1
     * - ref: bms:bmContentFormat.
     *
     * @var \Capture\StructType\BMContentFormatType[]
     */
    public $bmContentFormat;

    /**
     * Constructor method for BMContentFormatsType.
     *
     * @uses BMContentFormatsType::setBmContentFormat()
     *
     * @param \Capture\StructType\BMContentFormatType[] $bmContentFormat
     */
    public function __construct(array $bmContentFormat = [])
    {
        $this
            ->setBmContentFormat($bmContentFormat);
    }

    /**
     * Get bmContentFormat value.
     *
     * @return \Capture\StructType\BMContentFormatType[]
     */
    public function getBmContentFormat()
    {
        return $this->bmContentFormat;
    }

    /**
     * Set bmContentFormat value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMContentFormatType[] $bmContentFormat
     *
     * @return \Capture\StructType\BMContentFormatsType
     */
    public function setBmContentFormat(array $bmContentFormat = [])
    {
        foreach ($bmContentFormat as $bMContentFormatsTypeBmContentFormatItem) {
            // validation for constraint: itemType
            if (!$bMContentFormatsTypeBmContentFormatItem instanceof \Capture\StructType\BMContentFormatType) {
                throw new \InvalidArgumentException(sprintf('The bmContentFormat property can only contain items of \Capture\StructType\BMContentFormatType, "%s" given', is_object($bMContentFormatsTypeBmContentFormatItem) ? get_class($bMContentFormatsTypeBmContentFormatItem) : gettype($bMContentFormatsTypeBmContentFormatItem)), __LINE__);
            }
        }
        $this->bmContentFormat = $bmContentFormat;

        return $this;
    }

    /**
     * Add item to bmContentFormat value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMContentFormatType $item
     *
     * @return \Capture\StructType\BMContentFormatsType
     */
    public function addToBmContentFormat(\Capture\StructType\BMContentFormatType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\BMContentFormatType) {
            throw new \InvalidArgumentException(sprintf('The bmContentFormat property can only contain items of \Capture\StructType\BMContentFormatType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->bmContentFormat[] = $item;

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
     * @return \Capture\StructType\BMContentFormatsType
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
