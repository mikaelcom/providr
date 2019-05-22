<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetPoisAlongRouteResponse StructType.
 */
class GetPoisAlongRouteResponse extends AbstractStructBase
{
    /**
     * The GetPoisAlongRouteResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\PoisAlongRouteResponse
     */
    public $GetPoisAlongRouteResult;

    /**
     * Constructor method for GetPoisAlongRouteResponse.
     *
     * @uses GetPoisAlongRouteResponse::setGetPoisAlongRouteResult()
     *
     * @param \StructType\PoisAlongRouteResponse $getPoisAlongRouteResult
     */
    public function __construct(\StructType\PoisAlongRouteResponse $getPoisAlongRouteResult = null)
    {
        $this
            ->setGetPoisAlongRouteResult($getPoisAlongRouteResult);
    }

    /**
     * Get GetPoisAlongRouteResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\PoisAlongRouteResponse|null
     */
    public function getGetPoisAlongRouteResult()
    {
        return isset($this->GetPoisAlongRouteResult) ? $this->GetPoisAlongRouteResult : null;
    }

    /**
     * Set GetPoisAlongRouteResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\PoisAlongRouteResponse $getPoisAlongRouteResult
     *
     * @return \StructType\GetPoisAlongRouteResponse
     */
    public function setGetPoisAlongRouteResult(\StructType\PoisAlongRouteResponse $getPoisAlongRouteResult = null)
    {
        if (is_null($getPoisAlongRouteResult) || (is_array($getPoisAlongRouteResult) && empty($getPoisAlongRouteResult))) {
            unset($this->GetPoisAlongRouteResult);
        } else {
            $this->GetPoisAlongRouteResult = $getPoisAlongRouteResult;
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
     * @return \StructType\GetPoisAlongRouteResponse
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
