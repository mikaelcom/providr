<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMContentsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BMContentsType extends AbstractStructBase
{
    /**
     * The bmContent
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 1
     * - ref: bms:bmContent.
     *
     * @var \Capture\StructType\BMContentType[]
     */
    public $bmContent;

    /**
     * Constructor method for BMContentsType.
     *
     * @uses BMContentsType::setBmContent()
     *
     * @param \Capture\StructType\BMContentType[] $bmContent
     */
    public function __construct(array $bmContent = [])
    {
        $this
            ->setBmContent($bmContent);
    }

    /**
     * Get bmContent value.
     *
     * @return \Capture\StructType\BMContentType[]
     */
    public function getBmContent()
    {
        return $this->bmContent;
    }

    /**
     * Set bmContent value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMContentType[] $bmContent
     *
     * @return \Capture\StructType\BMContentsType
     */
    public function setBmContent(array $bmContent = [])
    {
        foreach ($bmContent as $bMContentsTypeBmContentItem) {
            // validation for constraint: itemType
            if (!$bMContentsTypeBmContentItem instanceof \Capture\StructType\BMContentType) {
                throw new \InvalidArgumentException(sprintf('The bmContent property can only contain items of \Capture\StructType\BMContentType, "%s" given', is_object($bMContentsTypeBmContentItem) ? get_class($bMContentsTypeBmContentItem) : gettype($bMContentsTypeBmContentItem)), __LINE__);
            }
        }
        $this->bmContent = $bmContent;

        return $this;
    }

    /**
     * Add item to bmContent value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMContentType $item
     *
     * @return \Capture\StructType\BMContentsType
     */
    public function addToBmContent(\Capture\StructType\BMContentType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\BMContentType) {
            throw new \InvalidArgumentException(sprintf('The bmContent property can only contain items of \Capture\StructType\BMContentType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->bmContent[] = $item;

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
     * @return \Capture\StructType\BMContentsType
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
