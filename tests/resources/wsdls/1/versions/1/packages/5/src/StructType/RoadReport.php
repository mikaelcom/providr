<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RoadReport StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:RoadReport.
 */
class RoadReport extends Report
{
    /**
     * The ReportLines
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfRoadReportLine
     */
    public $ReportLines;
    /**
     * The Disclaimers
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfstring
     */
    public $Disclaimers;

    /**
     * Constructor method for RoadReport.
     *
     * @uses RoadReport::setReportLines()
     * @uses RoadReport::setDisclaimers()
     *
     * @param \ArrayType\ArrayOfRoadReportLine $reportLines
     * @param \ArrayType\ArrayOfstring         $disclaimers
     */
    public function __construct(\ArrayType\ArrayOfRoadReportLine $reportLines = null, \ArrayType\ArrayOfstring $disclaimers = null)
    {
        $this
            ->setReportLines($reportLines)
            ->setDisclaimers($disclaimers);
    }

    /**
     * Get ReportLines value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfRoadReportLine|null
     */
    public function getReportLines()
    {
        return isset($this->ReportLines) ? $this->ReportLines : null;
    }

    /**
     * Set ReportLines value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfRoadReportLine $reportLines
     *
     * @return \StructType\RoadReport
     */
    public function setReportLines(\ArrayType\ArrayOfRoadReportLine $reportLines = null)
    {
        if (is_null($reportLines) || (is_array($reportLines) && empty($reportLines))) {
            unset($this->ReportLines);
        } else {
            $this->ReportLines = $reportLines;
        }

        return $this;
    }

    /**
     * Get Disclaimers value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfstring|null
     */
    public function getDisclaimers()
    {
        return isset($this->Disclaimers) ? $this->Disclaimers : null;
    }

    /**
     * Set Disclaimers value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfstring $disclaimers
     *
     * @return \StructType\RoadReport
     */
    public function setDisclaimers(\ArrayType\ArrayOfstring $disclaimers = null)
    {
        if (is_null($disclaimers) || (is_array($disclaimers) && empty($disclaimers))) {
            unset($this->Disclaimers);
        } else {
            $this->Disclaimers = $disclaimers;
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
     * @return \StructType\RoadReport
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
