<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DirectionsReportLeg StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:DirectionsReportLeg.
 */
class DirectionsReportLeg extends AbstractStructBase
{
    /**
     * The Origin
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GeocodeOutputLocation
     */
    public $Origin;
    /**
     * The ReportLines
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfDirectionsReportLine
     */
    public $ReportLines;
    /**
     * The Dest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GeocodeOutputLocation
     */
    public $Dest;

    /**
     * Constructor method for DirectionsReportLeg.
     *
     * @uses DirectionsReportLeg::setOrigin()
     * @uses DirectionsReportLeg::setReportLines()
     * @uses DirectionsReportLeg::setDest()
     *
     * @param \StructType\GeocodeOutputLocation      $origin
     * @param \ArrayType\ArrayOfDirectionsReportLine $reportLines
     * @param \StructType\GeocodeOutputLocation      $dest
     */
    public function __construct(\StructType\GeocodeOutputLocation $origin = null, \ArrayType\ArrayOfDirectionsReportLine $reportLines = null, \StructType\GeocodeOutputLocation $dest = null)
    {
        $this
            ->setOrigin($origin)
            ->setReportLines($reportLines)
            ->setDest($dest);
    }

    /**
     * Get Origin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GeocodeOutputLocation|null
     */
    public function getOrigin()
    {
        return isset($this->Origin) ? $this->Origin : null;
    }

    /**
     * Set Origin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GeocodeOutputLocation $origin
     *
     * @return \StructType\DirectionsReportLeg
     */
    public function setOrigin(\StructType\GeocodeOutputLocation $origin = null)
    {
        if (is_null($origin) || (is_array($origin) && empty($origin))) {
            unset($this->Origin);
        } else {
            $this->Origin = $origin;
        }

        return $this;
    }

    /**
     * Get ReportLines value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfDirectionsReportLine|null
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
     * @param \ArrayType\ArrayOfDirectionsReportLine $reportLines
     *
     * @return \StructType\DirectionsReportLeg
     */
    public function setReportLines(\ArrayType\ArrayOfDirectionsReportLine $reportLines = null)
    {
        if (is_null($reportLines) || (is_array($reportLines) && empty($reportLines))) {
            unset($this->ReportLines);
        } else {
            $this->ReportLines = $reportLines;
        }

        return $this;
    }

    /**
     * Get Dest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GeocodeOutputLocation|null
     */
    public function getDest()
    {
        return isset($this->Dest) ? $this->Dest : null;
    }

    /**
     * Set Dest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GeocodeOutputLocation $dest
     *
     * @return \StructType\DirectionsReportLeg
     */
    public function setDest(\StructType\GeocodeOutputLocation $dest = null)
    {
        if (is_null($dest) || (is_array($dest) && empty($dest))) {
            unset($this->Dest);
        } else {
            $this->Dest = $dest;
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
     * @return \StructType\DirectionsReportLeg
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
