<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetAvoidFavorSetsResponse StructType.
 */
class GetAvoidFavorSetsResponse extends AbstractStructBase
{
    /**
     * The GetAvoidFavorSetsResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\AFSetResponse
     */
    public $GetAvoidFavorSetsResult;

    /**
     * Constructor method for GetAvoidFavorSetsResponse.
     *
     * @uses GetAvoidFavorSetsResponse::setGetAvoidFavorSetsResult()
     *
     * @param \StructType\AFSetResponse $getAvoidFavorSetsResult
     */
    public function __construct(\StructType\AFSetResponse $getAvoidFavorSetsResult = null)
    {
        $this
            ->setGetAvoidFavorSetsResult($getAvoidFavorSetsResult);
    }

    /**
     * Get GetAvoidFavorSetsResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\AFSetResponse|null
     */
    public function getGetAvoidFavorSetsResult()
    {
        return isset($this->GetAvoidFavorSetsResult) ? $this->GetAvoidFavorSetsResult : null;
    }

    /**
     * Set GetAvoidFavorSetsResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\AFSetResponse $getAvoidFavorSetsResult
     *
     * @return \StructType\GetAvoidFavorSetsResponse
     */
    public function setGetAvoidFavorSetsResult(\StructType\AFSetResponse $getAvoidFavorSetsResult = null)
    {
        if (is_null($getAvoidFavorSetsResult) || (is_array($getAvoidFavorSetsResult) && empty($getAvoidFavorSetsResult))) {
            unset($this->GetAvoidFavorSetsResult);
        } else {
            $this->GetAvoidFavorSetsResult = $getAvoidFavorSetsResult;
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
     * @return \StructType\GetAvoidFavorSetsResponse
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
