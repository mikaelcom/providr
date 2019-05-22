<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMEssenceLocatorsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BMEssenceLocatorsType extends AbstractStructBase
{
    /**
     * The bmEssenceLocator
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 1
     * - ref: bms:bmEssenceLocator.
     *
     * @var \Capture\StructType\BMEssenceLocatorType[]
     */
    public $bmEssenceLocator;

    /**
     * Constructor method for BMEssenceLocatorsType.
     *
     * @uses BMEssenceLocatorsType::setBmEssenceLocator()
     *
     * @param \Capture\StructType\BMEssenceLocatorType[] $bmEssenceLocator
     */
    public function __construct(array $bmEssenceLocator = [])
    {
        $this
            ->setBmEssenceLocator($bmEssenceLocator);
    }

    /**
     * Get bmEssenceLocator value.
     *
     * @return \Capture\StructType\BMEssenceLocatorType[]
     */
    public function getBmEssenceLocator()
    {
        return $this->bmEssenceLocator;
    }

    /**
     * Set bmEssenceLocator value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMEssenceLocatorType[] $bmEssenceLocator
     *
     * @return \Capture\StructType\BMEssenceLocatorsType
     */
    public function setBmEssenceLocator(array $bmEssenceLocator = [])
    {
        foreach ($bmEssenceLocator as $bMEssenceLocatorsTypeBmEssenceLocatorItem) {
            // validation for constraint: itemType
            if (!$bMEssenceLocatorsTypeBmEssenceLocatorItem instanceof \Capture\StructType\BMEssenceLocatorType) {
                throw new \InvalidArgumentException(sprintf('The bmEssenceLocator property can only contain items of \Capture\StructType\BMEssenceLocatorType, "%s" given', is_object($bMEssenceLocatorsTypeBmEssenceLocatorItem) ? get_class($bMEssenceLocatorsTypeBmEssenceLocatorItem) : gettype($bMEssenceLocatorsTypeBmEssenceLocatorItem)), __LINE__);
            }
        }
        $this->bmEssenceLocator = $bmEssenceLocator;

        return $this;
    }

    /**
     * Add item to bmEssenceLocator value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMEssenceLocatorType $item
     *
     * @return \Capture\StructType\BMEssenceLocatorsType
     */
    public function addToBmEssenceLocator(\Capture\StructType\BMEssenceLocatorType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\BMEssenceLocatorType) {
            throw new \InvalidArgumentException(sprintf('The bmEssenceLocator property can only contain items of \Capture\StructType\BMEssenceLocatorType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->bmEssenceLocator[] = $item;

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
     * @return \Capture\StructType\BMEssenceLocatorsType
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
