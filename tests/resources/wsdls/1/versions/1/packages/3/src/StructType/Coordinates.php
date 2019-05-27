<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for coordinates StructType
 * Meta informations extracted from the WSDL
 * - documentation: Optional geospatial coordinates. 'posy' is the latitude. 'posx' is the longitude. Both are expressed in digital degrees.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Coordinates extends AbstractStructBase
{
    /**
     * The posy.
     *
     * @var float
     */
    public $posy;
    /**
     * The posx.
     *
     * @var float
     */
    public $posx;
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
     * The formatLanguage.
     *
     * @var string
     */
    public $formatLanguage;

    /**
     * Constructor method for coordinates.
     *
     * @uses Coordinates::setPosy()
     * @uses Coordinates::setPosx()
     * @uses Coordinates::setFormatLabel()
     * @uses Coordinates::setFormatDefinition()
     * @uses Coordinates::setFormatLink()
     * @uses Coordinates::setFormatLanguage()
     *
     * @param float  $posy
     * @param float  $posx
     * @param string $formatLabel
     * @param string $formatDefinition
     * @param string $formatLink
     * @param string $formatLanguage
     */
    public function __construct($posy = null, $posx = null, $formatLabel = null, $formatDefinition = null, $formatLink = null, $formatLanguage = null)
    {
        $this
            ->setPosy($posy)
            ->setPosx($posx)
            ->setFormatLabel($formatLabel)
            ->setFormatDefinition($formatDefinition)
            ->setFormatLink($formatLink)
            ->setFormatLanguage($formatLanguage);
    }

    /**
     * Get posy value.
     *
     * @return float|null
     */
    public function getPosy()
    {
        return $this->posy;
    }

    /**
     * Set posy value.
     *
     * @param float $posy
     *
     * @return \Capture\StructType\Coordinates
     */
    public function setPosy($posy = null)
    {
        $this->posy = $posy;

        return $this;
    }

    /**
     * Get posx value.
     *
     * @return float|null
     */
    public function getPosx()
    {
        return $this->posx;
    }

    /**
     * Set posx value.
     *
     * @param float $posx
     *
     * @return \Capture\StructType\Coordinates
     */
    public function setPosx($posx = null)
    {
        $this->posx = $posx;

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
     * @return \Capture\StructType\Coordinates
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
     * @return \Capture\StructType\Coordinates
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
     * @return \Capture\StructType\Coordinates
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
     * Get formatLanguage value.
     *
     * @return string|null
     */
    public function getFormatLanguage()
    {
        return $this->formatLanguage;
    }

    /**
     * Set formatLanguage value.
     *
     * @param string $formatLanguage
     *
     * @return \Capture\StructType\Coordinates
     */
    public function setFormatLanguage($formatLanguage = null)
    {
        // validation for constraint: string
        if (!is_null($formatLanguage) && !is_string($formatLanguage)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($formatLanguage)), __LINE__);
        }
        $this->formatLanguage = $formatLanguage;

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
     * @return \Capture\StructType\Coordinates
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
