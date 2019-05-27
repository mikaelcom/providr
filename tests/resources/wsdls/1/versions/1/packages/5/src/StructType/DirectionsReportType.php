<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DirectionsReportType StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:DirectionsReportType.
 */
class DirectionsReportType extends ReportType
{
    /**
     * The CondenseDirections
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $CondenseDirections;

    /**
     * Constructor method for DirectionsReportType.
     *
     * @uses DirectionsReportType::setCondenseDirections()
     *
     * @param bool $condenseDirections
     */
    public function __construct($condenseDirections = null)
    {
        $this
            ->setCondenseDirections($condenseDirections);
    }

    /**
     * Get CondenseDirections value.
     *
     * @return bool|null
     */
    public function getCondenseDirections()
    {
        return $this->CondenseDirections;
    }

    /**
     * Set CondenseDirections value.
     *
     * @param bool $condenseDirections
     *
     * @return \StructType\DirectionsReportType
     */
    public function setCondenseDirections($condenseDirections = null)
    {
        $this->CondenseDirections = $condenseDirections;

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
     * @return \StructType\DirectionsReportType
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
