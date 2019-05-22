<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ReduceTripResponse StructType.
 */
class ReduceTripResponse extends AbstractStructBase
{
    /**
     * The ReduceTripResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ReportResponse
     */
    public $ReduceTripResult;

    /**
     * Constructor method for ReduceTripResponse.
     *
     * @uses ReduceTripResponse::setReduceTripResult()
     *
     * @param \StructType\ReportResponse $reduceTripResult
     */
    public function __construct(\StructType\ReportResponse $reduceTripResult = null)
    {
        $this
            ->setReduceTripResult($reduceTripResult);
    }

    /**
     * Get ReduceTripResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ReportResponse|null
     */
    public function getReduceTripResult()
    {
        return isset($this->ReduceTripResult) ? $this->ReduceTripResult : null;
    }

    /**
     * Set ReduceTripResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ReportResponse $reduceTripResult
     *
     * @return \StructType\ReduceTripResponse
     */
    public function setReduceTripResult(\StructType\ReportResponse $reduceTripResult = null)
    {
        if (is_null($reduceTripResult) || (is_array($reduceTripResult) && empty($reduceTripResult))) {
            unset($this->ReduceTripResult);
        } else {
            $this->ReduceTripResult = $reduceTripResult;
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
     * @return \StructType\ReduceTripResponse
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
