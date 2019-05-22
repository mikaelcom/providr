<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMObjectsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BMObjectsType extends AbstractStructBase
{
    /**
     * The bmObject
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 1
     * - ref: bms:bmObject.
     *
     * @var \Capture\StructType\BMObjectType[]
     */
    public $bmObject;

    /**
     * Constructor method for BMObjectsType.
     *
     * @uses BMObjectsType::setBmObject()
     *
     * @param \Capture\StructType\BMObjectType[] $bmObject
     */
    public function __construct(array $bmObject = [])
    {
        $this
            ->setBmObject($bmObject);
    }

    /**
     * Get bmObject value.
     *
     * @return \Capture\StructType\BMObjectType[]
     */
    public function getBmObject()
    {
        return $this->bmObject;
    }

    /**
     * Set bmObject value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMObjectType[] $bmObject
     *
     * @return \Capture\StructType\BMObjectsType
     */
    public function setBmObject(array $bmObject = [])
    {
        foreach ($bmObject as $bMObjectsTypeBmObjectItem) {
            // validation for constraint: itemType
            if (!$bMObjectsTypeBmObjectItem instanceof \Capture\StructType\BMObjectType) {
                throw new \InvalidArgumentException(sprintf('The bmObject property can only contain items of \Capture\StructType\BMObjectType, "%s" given', is_object($bMObjectsTypeBmObjectItem) ? get_class($bMObjectsTypeBmObjectItem) : gettype($bMObjectsTypeBmObjectItem)), __LINE__);
            }
        }
        $this->bmObject = $bmObject;

        return $this;
    }

    /**
     * Add item to bmObject value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\BMObjectType $item
     *
     * @return \Capture\StructType\BMObjectsType
     */
    public function addToBmObject(\Capture\StructType\BMObjectType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\BMObjectType) {
            throw new \InvalidArgumentException(sprintf('The bmObject property can only contain items of \Capture\StructType\BMObjectType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->bmObject[] = $item;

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
     * @return \Capture\StructType\BMObjectsType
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
