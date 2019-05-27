<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetReportsLegacyResponse StructType.
 */
class GetReportsLegacyResponse extends AbstractStructBase
{
    /**
     * The GetReportsLegacyResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ReportResponseLegacy
     */
    public $GetReportsLegacyResult;

    /**
     * Constructor method for GetReportsLegacyResponse.
     *
     * @uses GetReportsLegacyResponse::setGetReportsLegacyResult()
     *
     * @param \StructType\ReportResponseLegacy $getReportsLegacyResult
     */
    public function __construct(\StructType\ReportResponseLegacy $getReportsLegacyResult = null)
    {
        $this
            ->setGetReportsLegacyResult($getReportsLegacyResult);
    }

    /**
     * Get GetReportsLegacyResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ReportResponseLegacy|null
     */
    public function getGetReportsLegacyResult()
    {
        return isset($this->GetReportsLegacyResult) ? $this->GetReportsLegacyResult : null;
    }

    /**
     * Set GetReportsLegacyResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ReportResponseLegacy $getReportsLegacyResult
     *
     * @return \StructType\GetReportsLegacyResponse
     */
    public function setGetReportsLegacyResult(\StructType\ReportResponseLegacy $getReportsLegacyResult = null)
    {
        if (is_null($getReportsLegacyResult) || (is_array($getReportsLegacyResult) && empty($getReportsLegacyResult))) {
            unset($this->GetReportsLegacyResult);
        } else {
            $this->GetReportsLegacyResult = $getReportsLegacyResult;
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
     * @return \StructType\GetReportsLegacyResponse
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
