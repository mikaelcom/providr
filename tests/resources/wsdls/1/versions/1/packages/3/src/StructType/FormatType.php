<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for FormatType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Characteristics of files, video, audio and ancillary data.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class FormatType extends ResourceType
{
    /**
     * The technicalAttribute
     * Meta informations extracted from the WSDL
     * - documentation: User defined technical attributes. See 'technical attribute' in EBU Tech 3293 for more information. | Optional | Optional
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TechnicalAttributeType[]
     */
    public $technicalAttribute;

    /**
     * Constructor method for FormatType.
     *
     * @uses FormatType::setTechnicalAttribute()
     *
     * @param \Capture\StructType\TechnicalAttributeType[] $technicalAttribute
     */
    public function __construct(array $technicalAttribute = [])
    {
        $this
            ->setTechnicalAttribute($technicalAttribute);
    }

    /**
     * Get technicalAttribute value.
     *
     * @return \Capture\StructType\TechnicalAttributeType[]|null
     */
    public function getTechnicalAttribute()
    {
        return $this->technicalAttribute;
    }

    /**
     * Set technicalAttribute value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TechnicalAttributeType[] $technicalAttribute
     *
     * @return \Capture\StructType\FormatType
     */
    public function setTechnicalAttribute(array $technicalAttribute = [])
    {
        foreach ($technicalAttribute as $formatTypeTechnicalAttributeItem) {
            // validation for constraint: itemType
            if (!$formatTypeTechnicalAttributeItem instanceof \Capture\StructType\TechnicalAttributeType) {
                throw new \InvalidArgumentException(sprintf('The technicalAttribute property can only contain items of \Capture\StructType\TechnicalAttributeType, "%s" given', is_object($formatTypeTechnicalAttributeItem) ? get_class($formatTypeTechnicalAttributeItem) : gettype($formatTypeTechnicalAttributeItem)), __LINE__);
            }
        }
        $this->technicalAttribute = $technicalAttribute;

        return $this;
    }

    /**
     * Add item to technicalAttribute value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TechnicalAttributeType $item
     *
     * @return \Capture\StructType\FormatType
     */
    public function addToTechnicalAttribute(\Capture\StructType\TechnicalAttributeType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TechnicalAttributeType) {
            throw new \InvalidArgumentException(sprintf('The technicalAttribute property can only contain items of \Capture\StructType\TechnicalAttributeType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->technicalAttribute[] = $item;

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
     * @return \Capture\StructType\FormatType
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
