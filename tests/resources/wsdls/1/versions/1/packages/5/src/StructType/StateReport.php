<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StateReport StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:StateReport.
 */
class StateReport extends Report
{
    /**
     * The MileageReportLines
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfStopReportLine
     */
    public $MileageReportLines;
    /**
     * The StateReportLines
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfStateCostReportLine
     */
    public $StateReportLines;

    /**
     * Constructor method for StateReport.
     *
     * @uses StateReport::setMileageReportLines()
     * @uses StateReport::setStateReportLines()
     *
     * @param \ArrayType\ArrayOfStopReportLine      $mileageReportLines
     * @param \ArrayType\ArrayOfStateCostReportLine $stateReportLines
     */
    public function __construct(\ArrayType\ArrayOfStopReportLine $mileageReportLines = null, \ArrayType\ArrayOfStateCostReportLine $stateReportLines = null)
    {
        $this
            ->setMileageReportLines($mileageReportLines)
            ->setStateReportLines($stateReportLines);
    }

    /**
     * Get MileageReportLines value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfStopReportLine|null
     */
    public function getMileageReportLines()
    {
        return isset($this->MileageReportLines) ? $this->MileageReportLines : null;
    }

    /**
     * Set MileageReportLines value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfStopReportLine $mileageReportLines
     *
     * @return \StructType\StateReport
     */
    public function setMileageReportLines(\ArrayType\ArrayOfStopReportLine $mileageReportLines = null)
    {
        if (is_null($mileageReportLines) || (is_array($mileageReportLines) && empty($mileageReportLines))) {
            unset($this->MileageReportLines);
        } else {
            $this->MileageReportLines = $mileageReportLines;
        }

        return $this;
    }

    /**
     * Get StateReportLines value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfStateCostReportLine|null
     */
    public function getStateReportLines()
    {
        return isset($this->StateReportLines) ? $this->StateReportLines : null;
    }

    /**
     * Set StateReportLines value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfStateCostReportLine $stateReportLines
     *
     * @return \StructType\StateReport
     */
    public function setStateReportLines(\ArrayType\ArrayOfStateCostReportLine $stateReportLines = null)
    {
        if (is_null($stateReportLines) || (is_array($stateReportLines) && empty($stateReportLines))) {
            unset($this->StateReportLines);
        } else {
            $this->StateReportLines = $stateReportLines;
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
     * @return \StructType\StateReport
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
