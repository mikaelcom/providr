<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for EditUnitNumberType StructType
 * Meta informations extracted from the WSDL
 * - documentation: A number of edit units as defined in EBU Tech 3293. An editUnit is the inverse of the edit rate, or corrected edit rate as the result of editUnit=1/(editrate*(factorNumerator/factorDenominator)). A number of edit units as defined in
 * EBU Tech 3293. An editUnit is the inverse of the edit rate, or corrected edit rate as the result of editUnit=1/(editRrate*(factorNumerator/factorDenominator)). Values of the combination of editRate, factorNumerator, and factorDenominator shall be
 * subject to the constraints listed in the Annex EditUnitNumberType. See EBU Tech 3293 for more information.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class EditUnitNumberType extends AbstractStructBase
{
    /**
     * The editRate
     * Meta informations extracted from the WSDL
     * - documentation: The base number of frames or samples per seconds. This base number can be corrected by a factor calculated as the product of the edit rate and 'factorNumerator/factorDenominator'. | Mandatory | Mandatory
     * - use: required.
     *
     * @var int
     */
    public $editRate;
    /**
     * The factorNumerator
     * Meta informations extracted from the WSDL
     * - documentation: The numerator of the correction factor. | Mandatory | Mandatory
     * - use: required.
     *
     * @var int
     */
    public $factorNumerator;
    /**
     * The factorDenominator
     * Meta informations extracted from the WSDL
     * - documentation: The denominator of the correction factor. | Mandatory | Mandatory
     * - use: required.
     *
     * @var int
     */
    public $factorDenominator;
    /**
     * The _.
     *
     * @var int
     */
    public $_;

    /**
     * Constructor method for EditUnitNumberType.
     *
     * @uses EditUnitNumberType::setEditRate()
     * @uses EditUnitNumberType::setFactorNumerator()
     * @uses EditUnitNumberType::setFactorDenominator()
     * @uses EditUnitNumberType::set_()
     *
     * @param int $editRate
     * @param int $factorNumerator
     * @param int $factorDenominator
     * @param int $_
     */
    public function __construct($editRate = null, $factorNumerator = null, $factorDenominator = null, $_ = null)
    {
        $this
            ->setEditRate($editRate)
            ->setFactorNumerator($factorNumerator)
            ->setFactorDenominator($factorDenominator)
            ->set_($_);
    }

    /**
     * Get editRate value.
     *
     * @return int
     */
    public function getEditRate()
    {
        return $this->editRate;
    }

    /**
     * Set editRate value.
     *
     * @param int $editRate
     *
     * @return \Capture\StructType\EditUnitNumberType
     */
    public function setEditRate($editRate = null)
    {
        // validation for constraint: int
        if (!is_null($editRate) && !is_numeric($editRate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($editRate)), __LINE__);
        }
        $this->editRate = $editRate;

        return $this;
    }

    /**
     * Get factorNumerator value.
     *
     * @return int
     */
    public function getFactorNumerator()
    {
        return $this->factorNumerator;
    }

    /**
     * Set factorNumerator value.
     *
     * @param int $factorNumerator
     *
     * @return \Capture\StructType\EditUnitNumberType
     */
    public function setFactorNumerator($factorNumerator = null)
    {
        // validation for constraint: int
        if (!is_null($factorNumerator) && !is_numeric($factorNumerator)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($factorNumerator)), __LINE__);
        }
        $this->factorNumerator = $factorNumerator;

        return $this;
    }

    /**
     * Get factorDenominator value.
     *
     * @return int
     */
    public function getFactorDenominator()
    {
        return $this->factorDenominator;
    }

    /**
     * Set factorDenominator value.
     *
     * @param int $factorDenominator
     *
     * @return \Capture\StructType\EditUnitNumberType
     */
    public function setFactorDenominator($factorDenominator = null)
    {
        // validation for constraint: int
        if (!is_null($factorDenominator) && !is_numeric($factorDenominator)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($factorDenominator)), __LINE__);
        }
        $this->factorDenominator = $factorDenominator;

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
     * @return \Capture\StructType\EditUnitNumberType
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
     * @return \Capture\StructType\EditUnitNumberType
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
