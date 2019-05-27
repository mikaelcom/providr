<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for typeType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class TypeType extends AbstractStructBase
{
    /**
     * The genre
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Genre[]
     */
    public $genre;
    /**
     * The objectType
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ObjectType[]
     */
    public $objectType;
    /**
     * The targetAudience
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TargetAudience[]
     */
    public $targetAudience;

    /**
     * Constructor method for typeType.
     *
     * @uses TypeType::setGenre()
     * @uses TypeType::setObjectType()
     * @uses TypeType::setTargetAudience()
     *
     * @param \Capture\StructType\Genre[]          $genre
     * @param \Capture\StructType\ObjectType[]     $objectType
     * @param \Capture\StructType\TargetAudience[] $targetAudience
     */
    public function __construct(array $genre = [], array $objectType = [], array $targetAudience = [])
    {
        $this
            ->setGenre($genre)
            ->setObjectType($objectType)
            ->setTargetAudience($targetAudience);
    }

    /**
     * Get genre value.
     *
     * @return \Capture\StructType\Genre[]|null
     */
    public function getGenre()
    {
        return $this->genre;
    }

    /**
     * Set genre value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\Genre[] $genre
     *
     * @return \Capture\StructType\TypeType
     */
    public function setGenre(array $genre = [])
    {
        foreach ($genre as $typeTypeGenreItem) {
            // validation for constraint: itemType
            if (!$typeTypeGenreItem instanceof \Capture\StructType\Genre) {
                throw new \InvalidArgumentException(sprintf('The genre property can only contain items of \Capture\StructType\Genre, "%s" given', is_object($typeTypeGenreItem) ? get_class($typeTypeGenreItem) : gettype($typeTypeGenreItem)), __LINE__);
            }
        }
        $this->genre = $genre;

        return $this;
    }

    /**
     * Add item to genre value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\Genre $item
     *
     * @return \Capture\StructType\TypeType
     */
    public function addToGenre(\Capture\StructType\Genre $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\Genre) {
            throw new \InvalidArgumentException(sprintf('The genre property can only contain items of \Capture\StructType\Genre, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->genre[] = $item;

        return $this;
    }

    /**
     * Get objectType value.
     *
     * @return \Capture\StructType\ObjectType[]|null
     */
    public function getObjectType()
    {
        return $this->objectType;
    }

    /**
     * Set objectType value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\ObjectType[] $objectType
     *
     * @return \Capture\StructType\TypeType
     */
    public function setObjectType(array $objectType = [])
    {
        foreach ($objectType as $typeTypeObjectTypeItem) {
            // validation for constraint: itemType
            if (!$typeTypeObjectTypeItem instanceof \Capture\StructType\ObjectType) {
                throw new \InvalidArgumentException(sprintf('The objectType property can only contain items of \Capture\StructType\ObjectType, "%s" given', is_object($typeTypeObjectTypeItem) ? get_class($typeTypeObjectTypeItem) : gettype($typeTypeObjectTypeItem)), __LINE__);
            }
        }
        $this->objectType = $objectType;

        return $this;
    }

    /**
     * Add item to objectType value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\ObjectType $item
     *
     * @return \Capture\StructType\TypeType
     */
    public function addToObjectType(\Capture\StructType\ObjectType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\ObjectType) {
            throw new \InvalidArgumentException(sprintf('The objectType property can only contain items of \Capture\StructType\ObjectType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->objectType[] = $item;

        return $this;
    }

    /**
     * Get targetAudience value.
     *
     * @return \Capture\StructType\TargetAudience[]|null
     */
    public function getTargetAudience()
    {
        return $this->targetAudience;
    }

    /**
     * Set targetAudience value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TargetAudience[] $targetAudience
     *
     * @return \Capture\StructType\TypeType
     */
    public function setTargetAudience(array $targetAudience = [])
    {
        foreach ($targetAudience as $typeTypeTargetAudienceItem) {
            // validation for constraint: itemType
            if (!$typeTypeTargetAudienceItem instanceof \Capture\StructType\TargetAudience) {
                throw new \InvalidArgumentException(sprintf('The targetAudience property can only contain items of \Capture\StructType\TargetAudience, "%s" given', is_object($typeTypeTargetAudienceItem) ? get_class($typeTypeTargetAudienceItem) : gettype($typeTypeTargetAudienceItem)), __LINE__);
            }
        }
        $this->targetAudience = $targetAudience;

        return $this;
    }

    /**
     * Add item to targetAudience value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TargetAudience $item
     *
     * @return \Capture\StructType\TypeType
     */
    public function addToTargetAudience(\Capture\StructType\TargetAudience $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TargetAudience) {
            throw new \InvalidArgumentException(sprintf('The targetAudience property can only contain items of \Capture\StructType\TargetAudience, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->targetAudience[] = $item;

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
     * @return \Capture\StructType\TypeType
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
