<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetAvoidFavorResponse StructType.
 */
class GetAvoidFavorResponse extends AbstractStructBase
{
    /**
     * The GetAvoidFavorResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\AvoidFavorResponse
     */
    public $GetAvoidFavorResult;

    /**
     * Constructor method for GetAvoidFavorResponse.
     *
     * @uses GetAvoidFavorResponse::setGetAvoidFavorResult()
     *
     * @param \StructType\AvoidFavorResponse $getAvoidFavorResult
     */
    public function __construct(\StructType\AvoidFavorResponse $getAvoidFavorResult = null)
    {
        $this
            ->setGetAvoidFavorResult($getAvoidFavorResult);
    }

    /**
     * Get GetAvoidFavorResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\AvoidFavorResponse|null
     */
    public function getGetAvoidFavorResult()
    {
        return isset($this->GetAvoidFavorResult) ? $this->GetAvoidFavorResult : null;
    }

    /**
     * Set GetAvoidFavorResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\AvoidFavorResponse $getAvoidFavorResult
     *
     * @return \StructType\GetAvoidFavorResponse
     */
    public function setGetAvoidFavorResult(\StructType\AvoidFavorResponse $getAvoidFavorResult = null)
    {
        if (is_null($getAvoidFavorResult) || (is_array($getAvoidFavorResult) && empty($getAvoidFavorResult))) {
            unset($this->GetAvoidFavorResult);
        } else {
            $this->GetAvoidFavorResult = $getAvoidFavorResult;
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
     * @return \StructType\GetAvoidFavorResponse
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
