<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GeoTunnelReportType StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GeoTunnelReportType.
 */
class GeoTunnelReportType extends ReportType
{
    /**
     * The CiteInterval.
     *
     * @var float
     */
    public $CiteInterval;

    /**
     * Constructor method for GeoTunnelReportType.
     *
     * @uses GeoTunnelReportType::setCiteInterval()
     *
     * @param float $citeInterval
     */
    public function __construct($citeInterval = null)
    {
        $this
            ->setCiteInterval($citeInterval);
    }

    /**
     * Get CiteInterval value.
     *
     * @return float|null
     */
    public function getCiteInterval()
    {
        return $this->CiteInterval;
    }

    /**
     * Set CiteInterval value.
     *
     * @param float $citeInterval
     *
     * @return \StructType\GeoTunnelReportType
     */
    public function setCiteInterval($citeInterval = null)
    {
        $this->CiteInterval = $citeInterval;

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
     * @return \StructType\GeoTunnelReportType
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
