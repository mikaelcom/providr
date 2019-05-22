<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for MileageReportType StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:MileageReportType.
 */
class MileageReportType extends ReportType
{
    /**
     * The THoursWithSeconds
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $THoursWithSeconds;

    /**
     * Constructor method for MileageReportType.
     *
     * @uses MileageReportType::setTHoursWithSeconds()
     *
     * @param bool $tHoursWithSeconds
     */
    public function __construct($tHoursWithSeconds = null)
    {
        $this
            ->setTHoursWithSeconds($tHoursWithSeconds);
    }

    /**
     * Get THoursWithSeconds value.
     *
     * @return bool|null
     */
    public function getTHoursWithSeconds()
    {
        return $this->THoursWithSeconds;
    }

    /**
     * Set THoursWithSeconds value.
     *
     * @param bool $tHoursWithSeconds
     *
     * @return \StructType\MileageReportType
     */
    public function setTHoursWithSeconds($tHoursWithSeconds = null)
    {
        $this->THoursWithSeconds = $tHoursWithSeconds;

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
     * @return \StructType\MileageReportType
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
