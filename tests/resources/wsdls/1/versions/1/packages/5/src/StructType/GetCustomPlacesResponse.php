<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetCustomPlacesResponse StructType.
 */
class GetCustomPlacesResponse extends AbstractStructBase
{
    /**
     * The GetCustomPlacesResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CustomPlaceResponse
     */
    public $GetCustomPlacesResult;

    /**
     * Constructor method for GetCustomPlacesResponse.
     *
     * @uses GetCustomPlacesResponse::setGetCustomPlacesResult()
     *
     * @param \StructType\CustomPlaceResponse $getCustomPlacesResult
     */
    public function __construct(\StructType\CustomPlaceResponse $getCustomPlacesResult = null)
    {
        $this
            ->setGetCustomPlacesResult($getCustomPlacesResult);
    }

    /**
     * Get GetCustomPlacesResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CustomPlaceResponse|null
     */
    public function getGetCustomPlacesResult()
    {
        return isset($this->GetCustomPlacesResult) ? $this->GetCustomPlacesResult : null;
    }

    /**
     * Set GetCustomPlacesResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\CustomPlaceResponse $getCustomPlacesResult
     *
     * @return \StructType\GetCustomPlacesResponse
     */
    public function setGetCustomPlacesResult(\StructType\CustomPlaceResponse $getCustomPlacesResult = null)
    {
        if (is_null($getCustomPlacesResult) || (is_array($getCustomPlacesResult) && empty($getCustomPlacesResult))) {
            unset($this->GetCustomPlacesResult);
        } else {
            $this->GetCustomPlacesResult = $getCustomPlacesResult;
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
     * @return \StructType\GetCustomPlacesResponse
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
