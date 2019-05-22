<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DetailReportType StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:DetailReportType.
 */
class DetailReportType extends ReportType
{
    /**
     * The SeparateHeadingFromRoute
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $SeparateHeadingFromRoute;
    /**
     * The SegmentEndpoints
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $SegmentEndpoints;

    /**
     * Constructor method for DetailReportType.
     *
     * @uses DetailReportType::setSeparateHeadingFromRoute()
     * @uses DetailReportType::setSegmentEndpoints()
     *
     * @param bool $separateHeadingFromRoute
     * @param bool $segmentEndpoints
     */
    public function __construct($separateHeadingFromRoute = null, $segmentEndpoints = null)
    {
        $this
            ->setSeparateHeadingFromRoute($separateHeadingFromRoute)
            ->setSegmentEndpoints($segmentEndpoints);
    }

    /**
     * Get SeparateHeadingFromRoute value.
     *
     * @return bool|null
     */
    public function getSeparateHeadingFromRoute()
    {
        return $this->SeparateHeadingFromRoute;
    }

    /**
     * Set SeparateHeadingFromRoute value.
     *
     * @param bool $separateHeadingFromRoute
     *
     * @return \StructType\DetailReportType
     */
    public function setSeparateHeadingFromRoute($separateHeadingFromRoute = null)
    {
        $this->SeparateHeadingFromRoute = $separateHeadingFromRoute;

        return $this;
    }

    /**
     * Get SegmentEndpoints value.
     *
     * @return bool|null
     */
    public function getSegmentEndpoints()
    {
        return $this->SegmentEndpoints;
    }

    /**
     * Set SegmentEndpoints value.
     *
     * @param bool $segmentEndpoints
     *
     * @return \StructType\DetailReportType
     */
    public function setSegmentEndpoints($segmentEndpoints = null)
    {
        $this->SegmentEndpoints = $segmentEndpoints;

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
     * @return \StructType\DetailReportType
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
