<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CalculateMilesReport StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:CalculateMilesReport.
 */
class CalculateMilesReport extends Report
{
    /**
     * The TMiles
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var float
     */
    public $TMiles;

    /**
     * Constructor method for CalculateMilesReport.
     *
     * @uses CalculateMilesReport::setTMiles()
     *
     * @param float $tMiles
     */
    public function __construct($tMiles = null)
    {
        $this
            ->setTMiles($tMiles);
    }

    /**
     * Get TMiles value.
     *
     * @return float|null
     */
    public function getTMiles()
    {
        return $this->TMiles;
    }

    /**
     * Set TMiles value.
     *
     * @param float $tMiles
     *
     * @return \StructType\CalculateMilesReport
     */
    public function setTMiles($tMiles = null)
    {
        $this->TMiles = $tMiles;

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
     * @return \StructType\CalculateMilesReport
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
