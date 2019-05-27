<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TechnicalAttributeType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Allows users / implementers to define their own technical parameters as ‘string’ for which a format can be defined to restrict the string format. See 'TechnicalAttributeString' in EBU Tech 3293 for more information. | Type
 * information for the technical attribute, as specified in EBU Tech 3293. | Optional | Optional | Format information for the technical attribute, as specified in EBU Tech 3293. | Optional | Optional.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class TechnicalAttributeType extends AbstractStructBase
{
    /**
     * The _.
     *
     * @var string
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
     * The formatLabel.
     *
     * @var string
     */
    public $formatLabel;
    /**
     * The formatDefinition.
     *
     * @var string
     */
    public $formatDefinition;
    /**
     * The formatLink.
     *
     * @var string
     */
    public $formatLink;

    /**
     * Constructor method for TechnicalAttributeType.
     *
     * @uses TechnicalAttributeType::set_()
     * @uses TechnicalAttributeType::setTypeLabel()
     * @uses TechnicalAttributeType::setTypeDefinition()
     * @uses TechnicalAttributeType::setTypeLink()
     * @uses TechnicalAttributeType::setFormatLabel()
     * @uses TechnicalAttributeType::setFormatDefinition()
     * @uses TechnicalAttributeType::setFormatLink()
     *
     * @param string $_
     * @param string $typeLabel
     * @param string $typeDefinition
     * @param string $typeLink
     * @param string $formatLabel
     * @param string $formatDefinition
     * @param string $formatLink
     */
    public function __construct($_ = null, $typeLabel = null, $typeDefinition = null, $typeLink = null, $formatLabel = null, $formatDefinition = null, $formatLink = null)
    {
        $this
            ->set_($_)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink)
            ->setFormatLabel($formatLabel)
            ->setFormatDefinition($formatDefinition)
            ->setFormatLink($formatLink);
    }

    /**
     * Get _ value.
     *
     * @return string|null
     */
    public function get_()
    {
        return $this->_;
    }

    /**
     * Set _ value.
     *
     * @param string $_
     *
     * @return \Capture\StructType\TechnicalAttributeType
     */
    public function set_($_ = null)
    {
        // validation for constraint: string
        if (!is_null($_) && !is_string($_)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($_)), __LINE__);
        }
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
     * @return \Capture\StructType\TechnicalAttributeType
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
     * @return \Capture\StructType\TechnicalAttributeType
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
     * @return \Capture\StructType\TechnicalAttributeType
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
     * Get formatLabel value.
     *
     * @return string|null
     */
    public function getFormatLabel()
    {
        return $this->formatLabel;
    }

    /**
     * Set formatLabel value.
     *
     * @param string $formatLabel
     *
     * @return \Capture\StructType\TechnicalAttributeType
     */
    public function setFormatLabel($formatLabel = null)
    {
        // validation for constraint: string
        if (!is_null($formatLabel) && !is_string($formatLabel)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($formatLabel)), __LINE__);
        }
        $this->formatLabel = $formatLabel;

        return $this;
    }

    /**
     * Get formatDefinition value.
     *
     * @return string|null
     */
    public function getFormatDefinition()
    {
        return $this->formatDefinition;
    }

    /**
     * Set formatDefinition value.
     *
     * @param string $formatDefinition
     *
     * @return \Capture\StructType\TechnicalAttributeType
     */
    public function setFormatDefinition($formatDefinition = null)
    {
        // validation for constraint: string
        if (!is_null($formatDefinition) && !is_string($formatDefinition)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($formatDefinition)), __LINE__);
        }
        $this->formatDefinition = $formatDefinition;

        return $this;
    }

    /**
     * Get formatLink value.
     *
     * @return string|null
     */
    public function getFormatLink()
    {
        return $this->formatLink;
    }

    /**
     * Set formatLink value.
     *
     * @param string $formatLink
     *
     * @return \Capture\StructType\TechnicalAttributeType
     */
    public function setFormatLink($formatLink = null)
    {
        // validation for constraint: string
        if (!is_null($formatLink) && !is_string($formatLink)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($formatLink)), __LINE__);
        }
        $this->formatLink = $formatLink;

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
     * @return \Capture\StructType\TechnicalAttributeType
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
