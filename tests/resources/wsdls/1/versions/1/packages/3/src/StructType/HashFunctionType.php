<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for HashFunctionType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Different hash functions that can be used to hash the content, as defined in SMPTE ST 2032, in combination with type group description. | Hash function type. | Attributes from other namespaces are permitted. Lax processing requests
 * that a validator checks the attributes where access to the attribute's defining schema is available. | Attributes from the FIMS base namespace shall not be used.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class HashFunctionType extends \Capture\EnumType\HashFunctionTypes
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
     * Constructor method for HashFunctionType.
     *
     * @uses HashFunctionType::set_()
     * @uses HashFunctionType::setTypeLabel()
     * @uses HashFunctionType::setTypeDefinition()
     * @uses HashFunctionType::setTypeLink()
     *
     * @param string $_
     * @param string $typeLabel
     * @param string $typeDefinition
     * @param string $typeLink
     */
    public function __construct($_ = null, $typeLabel = null, $typeDefinition = null, $typeLink = null)
    {
        $this
            ->set_($_)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink);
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
     * @uses \Capture\EnumType\HashFunctionTypes::valueIsValid()
     * @uses \Capture\EnumType\HashFunctionTypes::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $_
     *
     * @return \Capture\StructType\HashFunctionType
     */
    public function set_($_ = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\HashFunctionTypes::valueIsValid($_)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $_, implode(', ', \Capture\EnumType\HashFunctionTypes::getValidValues())), __LINE__);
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
     * @return \Capture\StructType\HashFunctionType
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
     * @return \Capture\StructType\HashFunctionType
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
     * @return \Capture\StructType\HashFunctionType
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \Capture\StructType\HashFunctionType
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
