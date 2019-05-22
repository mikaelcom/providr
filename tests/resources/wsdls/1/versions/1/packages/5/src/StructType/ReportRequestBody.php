<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ReportRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ReportRequestBody.
 */
class ReportRequestBody extends AbstractStructBase
{
    /**
     * The ReportRoutes
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfReportRoute
     */
    public $ReportRoutes;

    /**
     * Constructor method for ReportRequestBody.
     *
     * @uses ReportRequestBody::setReportRoutes()
     *
     * @param \ArrayType\ArrayOfReportRoute $reportRoutes
     */
    public function __construct(\ArrayType\ArrayOfReportRoute $reportRoutes = null)
    {
        $this
            ->setReportRoutes($reportRoutes);
    }

    /**
     * Get ReportRoutes value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfReportRoute|null
     */
    public function getReportRoutes()
    {
        return isset($this->ReportRoutes) ? $this->ReportRoutes : null;
    }

    /**
     * Set ReportRoutes value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfReportRoute $reportRoutes
     *
     * @return \StructType\ReportRequestBody
     */
    public function setReportRoutes(\ArrayType\ArrayOfReportRoute $reportRoutes = null)
    {
        if (is_null($reportRoutes) || (is_array($reportRoutes) && empty($reportRoutes))) {
            unset($this->ReportRoutes);
        } else {
            $this->ReportRoutes = $reportRoutes;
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
     * @return \StructType\ReportRequestBody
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
