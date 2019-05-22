<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StateReportType StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:StateReportType.
 */
class StateReportType extends ReportType
{
    /**
     * The SortByRoute
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $SortByRoute;

    /**
     * Constructor method for StateReportType.
     *
     * @uses StateReportType::setSortByRoute()
     *
     * @param bool $sortByRoute
     */
    public function __construct($sortByRoute = null)
    {
        $this
            ->setSortByRoute($sortByRoute);
    }

    /**
     * Get SortByRoute value.
     *
     * @return bool|null
     */
    public function getSortByRoute()
    {
        return $this->SortByRoute;
    }

    /**
     * Set SortByRoute value.
     *
     * @param bool $sortByRoute
     *
     * @return \StructType\StateReportType
     */
    public function setSortByRoute($sortByRoute = null)
    {
        $this->SortByRoute = $sortByRoute;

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
     * @return \StructType\StateReportType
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
