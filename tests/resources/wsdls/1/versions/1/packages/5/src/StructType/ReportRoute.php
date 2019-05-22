<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ReportRoute StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ReportRoute.
 */
class ReportRoute extends Route
{
    /**
     * The ReportingOptions
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ReportOptions
     */
    public $ReportingOptions;
    /**
     * The ReportTypes
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfReportType
     */
    public $ReportTypes;

    /**
     * Constructor method for ReportRoute.
     *
     * @uses ReportRoute::setReportingOptions()
     * @uses ReportRoute::setReportTypes()
     *
     * @param \StructType\ReportOptions    $reportingOptions
     * @param \ArrayType\ArrayOfReportType $reportTypes
     */
    public function __construct(\StructType\ReportOptions $reportingOptions = null, \ArrayType\ArrayOfReportType $reportTypes = null)
    {
        $this
            ->setReportingOptions($reportingOptions)
            ->setReportTypes($reportTypes);
    }

    /**
     * Get ReportingOptions value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ReportOptions|null
     */
    public function getReportingOptions()
    {
        return isset($this->ReportingOptions) ? $this->ReportingOptions : null;
    }

    /**
     * Set ReportingOptions value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ReportOptions $reportingOptions
     *
     * @return \StructType\ReportRoute
     */
    public function setReportingOptions(\StructType\ReportOptions $reportingOptions = null)
    {
        if (is_null($reportingOptions) || (is_array($reportingOptions) && empty($reportingOptions))) {
            unset($this->ReportingOptions);
        } else {
            $this->ReportingOptions = $reportingOptions;
        }

        return $this;
    }

    /**
     * Get ReportTypes value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfReportType|null
     */
    public function getReportTypes()
    {
        return isset($this->ReportTypes) ? $this->ReportTypes : null;
    }

    /**
     * Set ReportTypes value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfReportType $reportTypes
     *
     * @return \StructType\ReportRoute
     */
    public function setReportTypes(\ArrayType\ArrayOfReportType $reportTypes = null)
    {
        if (is_null($reportTypes) || (is_array($reportTypes) && empty($reportTypes))) {
            unset($this->ReportTypes);
        } else {
            $this->ReportTypes = $reportTypes;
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
     * @return \StructType\ReportRoute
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
