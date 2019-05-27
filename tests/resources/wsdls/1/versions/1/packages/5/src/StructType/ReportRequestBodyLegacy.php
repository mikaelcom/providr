<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ReportRequestBodyLegacy StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ReportRequestBodyLegacy.
 */
class ReportRequestBodyLegacy extends AbstractStructBase
{
    /**
     * The ReportRoutesLegacy
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfReportRouteLegacy
     */
    public $ReportRoutesLegacy;

    /**
     * Constructor method for ReportRequestBodyLegacy.
     *
     * @uses ReportRequestBodyLegacy::setReportRoutesLegacy()
     *
     * @param \ArrayType\ArrayOfReportRouteLegacy $reportRoutesLegacy
     */
    public function __construct(\ArrayType\ArrayOfReportRouteLegacy $reportRoutesLegacy = null)
    {
        $this
            ->setReportRoutesLegacy($reportRoutesLegacy);
    }

    /**
     * Get ReportRoutesLegacy value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfReportRouteLegacy|null
     */
    public function getReportRoutesLegacy()
    {
        return isset($this->ReportRoutesLegacy) ? $this->ReportRoutesLegacy : null;
    }

    /**
     * Set ReportRoutesLegacy value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfReportRouteLegacy $reportRoutesLegacy
     *
     * @return \StructType\ReportRequestBodyLegacy
     */
    public function setReportRoutesLegacy(\ArrayType\ArrayOfReportRouteLegacy $reportRoutesLegacy = null)
    {
        if (is_null($reportRoutesLegacy) || (is_array($reportRoutesLegacy) && empty($reportRoutesLegacy))) {
            unset($this->ReportRoutesLegacy);
        } else {
            $this->ReportRoutesLegacy = $reportRoutesLegacy;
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
     * @return \StructType\ReportRequestBodyLegacy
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
