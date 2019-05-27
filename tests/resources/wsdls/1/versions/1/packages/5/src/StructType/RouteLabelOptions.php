<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RouteLabelOptions StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:RouteLabelOptions.
 */
class RouteLabelOptions extends AbstractStructBase
{
    /**
     * The Color
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RGB
     */
    public $Color;
    /**
     * The FontSize
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $FontSize;

    /**
     * Constructor method for RouteLabelOptions.
     *
     * @uses RouteLabelOptions::setColor()
     * @uses RouteLabelOptions::setFontSize()
     *
     * @param \StructType\RGB $color
     * @param int             $fontSize
     */
    public function __construct(\StructType\RGB $color = null, $fontSize = null)
    {
        $this
            ->setColor($color)
            ->setFontSize($fontSize);
    }

    /**
     * Get Color value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RGB|null
     */
    public function getColor()
    {
        return isset($this->Color) ? $this->Color : null;
    }

    /**
     * Set Color value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\RGB $color
     *
     * @return \StructType\RouteLabelOptions
     */
    public function setColor(\StructType\RGB $color = null)
    {
        if (is_null($color) || (is_array($color) && empty($color))) {
            unset($this->Color);
        } else {
            $this->Color = $color;
        }

        return $this;
    }

    /**
     * Get FontSize value.
     *
     * @return int|null
     */
    public function getFontSize()
    {
        return $this->FontSize;
    }

    /**
     * Set FontSize value.
     *
     * @param int $fontSize
     *
     * @return \StructType\RouteLabelOptions
     */
    public function setFontSize($fontSize = null)
    {
        // validation for constraint: int
        if (!is_null($fontSize) && !is_numeric($fontSize)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($fontSize)), __LINE__);
        }
        $this->FontSize = $fontSize;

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
     * @return \StructType\RouteLabelOptions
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
