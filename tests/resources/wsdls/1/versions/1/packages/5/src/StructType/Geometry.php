<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Geometry StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:Geometry.
 */
class Geometry extends AbstractStructBase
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
     * Constructor method for Geometry.
     *
     * @uses Geometry::setColor()
     *
     * @param \StructType\RGB $color
     */
    public function __construct(\StructType\RGB $color = null)
    {
        $this
            ->setColor($color);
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
     * @return \StructType\Geometry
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\Geometry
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
