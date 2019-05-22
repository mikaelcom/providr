<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RationalType StructType
 * Meta informations extracted from the WSDL
 * - documentation: A rational value expressed by its fraction of a second numerator and denominator components. Rational values can be used to represent edit rates. For example, a frame rate of 29.97 would be represented as 30 corrected by 1000
 * (numerator) / 1001 (denominator).
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class RationalType extends AbstractStructBase
{
    /**
     * The numerator
     * Meta informations extracted from the WSDL
     * - documentation: The numerator of the rational value. | Mandatory | Mandatory
     * - use: required.
     *
     * @var int
     */
    public $numerator;
    /**
     * The denominator
     * Meta informations extracted from the WSDL
     * - documentation: The denominator of the rational value. | Mandatory | Mandatory
     * - use: required.
     *
     * @var int
     */
    public $denominator;
    /**
     * The _.
     *
     * @var int
     */
    public $_;

    /**
     * Constructor method for RationalType.
     *
     * @uses RationalType::setNumerator()
     * @uses RationalType::setDenominator()
     * @uses RationalType::set_()
     *
     * @param int $numerator
     * @param int $denominator
     * @param int $_
     */
    public function __construct($numerator = null, $denominator = null, $_ = null)
    {
        $this
            ->setNumerator($numerator)
            ->setDenominator($denominator)
            ->set_($_);
    }

    /**
     * Get numerator value.
     *
     * @return int
     */
    public function getNumerator()
    {
        return $this->numerator;
    }

    /**
     * Set numerator value.
     *
     * @param int $numerator
     *
     * @return \Capture\StructType\RationalType
     */
    public function setNumerator($numerator = null)
    {
        // validation for constraint: int
        if (!is_null($numerator) && !is_numeric($numerator)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($numerator)), __LINE__);
        }
        $this->numerator = $numerator;

        return $this;
    }

    /**
     * Get denominator value.
     *
     * @return int
     */
    public function getDenominator()
    {
        return $this->denominator;
    }

    /**
     * Set denominator value.
     *
     * @param int $denominator
     *
     * @return \Capture\StructType\RationalType
     */
    public function setDenominator($denominator = null)
    {
        // validation for constraint: int
        if (!is_null($denominator) && !is_numeric($denominator)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($denominator)), __LINE__);
        }
        $this->denominator = $denominator;

        return $this;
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
     * @return \Capture\StructType\RationalType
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \Capture\StructType\RationalType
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
