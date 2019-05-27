<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetETAOutOfRouteReportResponse StructType.
 */
class GetETAOutOfRouteReportResponse extends AbstractStructBase
{
    /**
     * The GetETAOutOfRouteReportResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ReportResponse
     */
    public $GetETAOutOfRouteReportResult;

    /**
     * Constructor method for GetETAOutOfRouteReportResponse.
     *
     * @uses GetETAOutOfRouteReportResponse::setGetETAOutOfRouteReportResult()
     *
     * @param \StructType\ReportResponse $getETAOutOfRouteReportResult
     */
    public function __construct(\StructType\ReportResponse $getETAOutOfRouteReportResult = null)
    {
        $this
            ->setGetETAOutOfRouteReportResult($getETAOutOfRouteReportResult);
    }

    /**
     * Get GetETAOutOfRouteReportResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ReportResponse|null
     */
    public function getGetETAOutOfRouteReportResult()
    {
        return isset($this->GetETAOutOfRouteReportResult) ? $this->GetETAOutOfRouteReportResult : null;
    }

    /**
     * Set GetETAOutOfRouteReportResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ReportResponse $getETAOutOfRouteReportResult
     *
     * @return \StructType\GetETAOutOfRouteReportResponse
     */
    public function setGetETAOutOfRouteReportResult(\StructType\ReportResponse $getETAOutOfRouteReportResult = null)
    {
        if (is_null($getETAOutOfRouteReportResult) || (is_array($getETAOutOfRouteReportResult) && empty($getETAOutOfRouteReportResult))) {
            unset($this->GetETAOutOfRouteReportResult);
        } else {
            $this->GetETAOutOfRouteReportResult = $getETAOutOfRouteReportResult;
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
     * @return \StructType\GetETAOutOfRouteReportResponse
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
