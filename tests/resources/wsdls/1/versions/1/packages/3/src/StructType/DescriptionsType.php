<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DescriptionsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class DescriptionsType extends AbstractStructBase
{
    /**
     * The description
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 1
     * - ref: bms:description.
     *
     * @var \Capture\StructType\DescriptionType_1[]
     */
    public $description;

    /**
     * Constructor method for DescriptionsType.
     *
     * @uses DescriptionsType::setDescription()
     *
     * @param \Capture\StructType\DescriptionType_1[] $description
     */
    public function __construct(array $description = [])
    {
        $this
            ->setDescription($description);
    }

    /**
     * Get description value.
     *
     * @return \Capture\StructType\DescriptionType_1[]
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set description value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\DescriptionType_1[] $description
     *
     * @return \Capture\StructType\DescriptionsType
     */
    public function setDescription(array $description = [])
    {
        foreach ($description as $descriptionsTypeDescriptionItem) {
            // validation for constraint: itemType
            if (!$descriptionsTypeDescriptionItem instanceof \Capture\StructType\DescriptionType_1) {
                throw new \InvalidArgumentException(sprintf('The description property can only contain items of \Capture\StructType\DescriptionType_1, "%s" given', is_object($descriptionsTypeDescriptionItem) ? get_class($descriptionsTypeDescriptionItem) : gettype($descriptionsTypeDescriptionItem)), __LINE__);
            }
        }
        $this->description = $description;

        return $this;
    }

    /**
     * Add item to description value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\DescriptionType_1 $item
     *
     * @return \Capture\StructType\DescriptionsType
     */
    public function addToDescription(\Capture\StructType\DescriptionType_1 $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\DescriptionType_1) {
            throw new \InvalidArgumentException(sprintf('The description property can only contain items of \Capture\StructType\DescriptionType_1, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->description[] = $item;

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
     * @return \Capture\StructType\DescriptionsType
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
