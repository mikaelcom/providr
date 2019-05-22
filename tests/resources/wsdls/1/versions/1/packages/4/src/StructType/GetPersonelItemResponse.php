<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetPersonelItemResponse StructType.
 */
class GetPersonelItemResponse extends AbstractStructBase
{
    /**
     * The GetPersonelItemResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\PersonelItemResponse
     */
    public $GetPersonelItemResult;

    /**
     * Constructor method for GetPersonelItemResponse.
     *
     * @uses GetPersonelItemResponse::setGetPersonelItemResult()
     *
     * @param \StructType\PersonelItemResponse $getPersonelItemResult
     */
    public function __construct(\StructType\PersonelItemResponse $getPersonelItemResult = null)
    {
        $this
            ->setGetPersonelItemResult($getPersonelItemResult);
    }

    /**
     * Get GetPersonelItemResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\PersonelItemResponse|null
     */
    public function getGetPersonelItemResult()
    {
        return isset($this->GetPersonelItemResult) ? $this->GetPersonelItemResult : null;
    }

    /**
     * Set GetPersonelItemResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\PersonelItemResponse $getPersonelItemResult
     *
     * @return \StructType\GetPersonelItemResponse
     */
    public function setGetPersonelItemResult(\StructType\PersonelItemResponse $getPersonelItemResult = null)
    {
        if (is_null($getPersonelItemResult) || (is_array($getPersonelItemResult) && empty($getPersonelItemResult))) {
            unset($this->GetPersonelItemResult);
        } else {
            $this->GetPersonelItemResult = $getPersonelItemResult;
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
     * @return \StructType\GetPersonelItemResponse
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
