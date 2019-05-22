<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for containerFormat StructType
 * Meta informations extracted from the WSDL
 * - documentation: Defines the file format for the data. See 'fileFormat' in EBU Tech 3293 for more information. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
 * - type: bms:ContainerFormatType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ContainerFormat extends AbstractStructBase
{
    /**
     * The _.
     *
     * @var string
     */
    public $_;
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
     * Constructor method for containerFormat.
     *
     * @uses ContainerFormat::set_()
     * @uses ContainerFormat::setFormatLabel()
     * @uses ContainerFormat::setFormatDefinition()
     * @uses ContainerFormat::setFormatLink()
     *
     * @param string $_
     * @param string $formatLabel
     * @param string $formatDefinition
     * @param string $formatLink
     */
    public function __construct($_ = null, $formatLabel = null, $formatDefinition = null, $formatLink = null)
    {
        $this
            ->set_($_)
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
     * @return \Capture\StructType\ContainerFormat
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
     * @return \Capture\StructType\ContainerFormat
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
     * @return \Capture\StructType\ContainerFormat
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
     * @return \Capture\StructType\ContainerFormat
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
     * @return \Capture\StructType\ContainerFormat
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
