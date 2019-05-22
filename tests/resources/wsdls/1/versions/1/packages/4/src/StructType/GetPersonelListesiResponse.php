<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetPersonelListesiResponse StructType.
 */
class GetPersonelListesiResponse extends AbstractStructBase
{
    /**
     * The GetPersonelListesiResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\PersonelResponse
     */
    public $GetPersonelListesiResult;

    /**
     * Constructor method for GetPersonelListesiResponse.
     *
     * @uses GetPersonelListesiResponse::setGetPersonelListesiResult()
     *
     * @param \StructType\PersonelResponse $getPersonelListesiResult
     */
    public function __construct(\StructType\PersonelResponse $getPersonelListesiResult = null)
    {
        $this
            ->setGetPersonelListesiResult($getPersonelListesiResult);
    }

    /**
     * Get GetPersonelListesiResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\PersonelResponse|null
     */
    public function getGetPersonelListesiResult()
    {
        return isset($this->GetPersonelListesiResult) ? $this->GetPersonelListesiResult : null;
    }

    /**
     * Set GetPersonelListesiResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\PersonelResponse $getPersonelListesiResult
     *
     * @return \StructType\GetPersonelListesiResponse
     */
    public function setGetPersonelListesiResult(\StructType\PersonelResponse $getPersonelListesiResult = null)
    {
        if (is_null($getPersonelListesiResult) || (is_array($getPersonelListesiResult) && empty($getPersonelListesiResult))) {
            unset($this->GetPersonelListesiResult);
        } else {
            $this->GetPersonelListesiResult = $getPersonelListesiResult;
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
     * @return \StructType\GetPersonelListesiResponse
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
