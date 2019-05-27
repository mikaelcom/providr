<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for LengthType StructType
 * Meta informations extracted from the WSDL
 * - documentation: A length value and its unit of measurement.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class LengthType extends AbstractStructBase
{
    /**
     * The _.
     *
     * @var int
     */
    public $_;
    /**
     * The unit
     * Meta informations extracted from the WSDL
     * - documentation: Specifies the unit in which the length is expressed. See '@unit' in EBU Tech 3293 for more information. | Optional | Optional.
     *
     * @var string
     */
    public $unit;

    /**
     * Constructor method for LengthType.
     *
     * @uses LengthType::set_()
     * @uses LengthType::setUnit()
     *
     * @param int    $_
     * @param string $unit
     */
    public function __construct($_ = null, $unit = null)
    {
        $this
            ->set_($_)
            ->setUnit($unit);
    }

    /**
     * Get _ value.
     *
     * @return int|null
     */
    public function get_()
    {
        return $this->_;
    }

    /**
     * Set _ value.
     *
     * @param int $_
     *
     * @return \Capture\StructType\LengthType
     */
    public function set_($_ = null)
    {
        // validation for constraint: int
        if (!is_null($_) && !is_numeric($_)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($_)), __LINE__);
        }
        $this->_ = $_;

        return $this;
    }

    /**
     * Get unit value.
     *
     * @return string|null
     */
    public function getUnit()
    {
        return $this->unit;
    }

    /**
     * Set unit value.
     *
     * @param string $unit
     *
     * @return \Capture\StructType\LengthType
     */
    public function setUnit($unit = null)
    {
        // validation for constraint: string
        if (!is_null($unit) && !is_string($unit)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($unit)), __LINE__);
        }
        $this->unit = $unit;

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
     * @return \Capture\StructType\LengthType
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
