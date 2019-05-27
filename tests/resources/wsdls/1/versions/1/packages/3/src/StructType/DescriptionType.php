<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for descriptionType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class DescriptionType extends TextElementType
{
    /**
     * The _.
     *
     * @var \Capture\StructType\TextElementType
     */
    public $_;
    /**
     * The typeLabel.
     *
     * @var string
     */
    public $typeLabel;
    /**
     * The typeDefinition.
     *
     * @var string
     */
    public $typeDefinition;
    /**
     * The typeLink.
     *
     * @var string
     */
    public $typeLink;
    /**
     * The typeLanguage.
     *
     * @var string
     */
    public $typeLanguage;

    /**
     * Constructor method for descriptionType.
     *
     * @uses DescriptionType::set_()
     * @uses DescriptionType::setTypeLabel()
     * @uses DescriptionType::setTypeDefinition()
     * @uses DescriptionType::setTypeLink()
     * @uses DescriptionType::setTypeLanguage()
     *
     * @param \Capture\StructType\TextElementType $_
     * @param string                              $typeLabel
     * @param string                              $typeDefinition
     * @param string                              $typeLink
     * @param string                              $typeLanguage
     */
    public function __construct(\Capture\StructType\TextElementType $_ = null, $typeLabel = null, $typeDefinition = null, $typeLink = null, $typeLanguage = null)
    {
        $this
            ->set_($_)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink)
            ->setTypeLanguage($typeLanguage);
    }

    /**
     * Get _ value.
     *
     * @return \Capture\StructType\TextElementType|null
     */
    public function get_()
    {
        return $this->_;
    }

    /**
     * Set _ value.
     *
     * @param \Capture\StructType\TextElementType $_
     *
     * @return \Capture\StructType\DescriptionType
     */
    public function set_(\Capture\StructType\TextElementType $_ = null)
    {
        $this->_ = $_;

        return $this;
    }

    /**
     * Get typeLabel value.
     *
     * @return string|null
     */
    public function getTypeLabel()
    {
        return $this->typeLabel;
    }

    /**
     * Set typeLabel value.
     *
     * @param string $typeLabel
     *
     * @return \Capture\StructType\DescriptionType
     */
    public function setTypeLabel($typeLabel = null)
    {
        // validation for constraint: string
        if (!is_null($typeLabel) && !is_string($typeLabel)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLabel)), __LINE__);
        }
        $this->typeLabel = $typeLabel;

        return $this;
    }

    /**
     * Get typeDefinition value.
     *
     * @return string|null
     */
    public function getTypeDefinition()
    {
        return $this->typeDefinition;
    }

    /**
     * Set typeDefinition value.
     *
     * @param string $typeDefinition
     *
     * @return \Capture\StructType\DescriptionType
     */
    public function setTypeDefinition($typeDefinition = null)
    {
        // validation for constraint: string
        if (!is_null($typeDefinition) && !is_string($typeDefinition)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeDefinition)), __LINE__);
        }
        $this->typeDefinition = $typeDefinition;

        return $this;
    }

    /**
     * Get typeLink value.
     *
     * @return string|null
     */
    public function getTypeLink()
    {
        return $this->typeLink;
    }

    /**
     * Set typeLink value.
     *
     * @param string $typeLink
     *
     * @return \Capture\StructType\DescriptionType
     */
    public function setTypeLink($typeLink = null)
    {
        // validation for constraint: string
        if (!is_null($typeLink) && !is_string($typeLink)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLink)), __LINE__);
        }
        $this->typeLink = $typeLink;

        return $this;
    }

    /**
     * Get typeLanguage value.
     *
     * @return string|null
     */
    public function getTypeLanguage()
    {
        return $this->typeLanguage;
    }

    /**
     * Set typeLanguage value.
     *
     * @param string $typeLanguage
     *
     * @return \Capture\StructType\DescriptionType
     */
    public function setTypeLanguage($typeLanguage = null)
    {
        // validation for constraint: string
        if (!is_null($typeLanguage) && !is_string($typeLanguage)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLanguage)), __LINE__);
        }
        $this->typeLanguage = $typeLanguage;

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
     * @return \Capture\StructType\DescriptionType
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
