<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetRouteMatrixResponse StructType.
 */
class GetRouteMatrixResponse extends AbstractStructBase
{
    /**
     * The GetRouteMatrixResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RouteMatrixResponse
     */
    public $GetRouteMatrixResult;

    /**
     * Constructor method for GetRouteMatrixResponse.
     *
     * @uses GetRouteMatrixResponse::setGetRouteMatrixResult()
     *
     * @param \StructType\RouteMatrixResponse $getRouteMatrixResult
     */
    public function __construct(\StructType\RouteMatrixResponse $getRouteMatrixResult = null)
    {
        $this
            ->setGetRouteMatrixResult($getRouteMatrixResult);
    }

    /**
     * Get GetRouteMatrixResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RouteMatrixResponse|null
     */
    public function getGetRouteMatrixResult()
    {
        return isset($this->GetRouteMatrixResult) ? $this->GetRouteMatrixResult : null;
    }

    /**
     * Set GetRouteMatrixResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\RouteMatrixResponse $getRouteMatrixResult
     *
     * @return \StructType\GetRouteMatrixResponse
     */
    public function setGetRouteMatrixResult(\StructType\RouteMatrixResponse $getRouteMatrixResult = null)
    {
        if (is_null($getRouteMatrixResult) || (is_array($getRouteMatrixResult) && empty($getRouteMatrixResult))) {
            unset($this->GetRouteMatrixResult);
        } else {
            $this->GetRouteMatrixResult = $getRouteMatrixResult;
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
     * @return \StructType\GetRouteMatrixResponse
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
