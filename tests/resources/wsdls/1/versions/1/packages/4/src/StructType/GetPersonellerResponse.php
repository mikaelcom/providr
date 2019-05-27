<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetPersonellerResponse StructType.
 */
class GetPersonellerResponse extends AbstractStructBase
{
    /**
     * The GetPersonellerResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\PersonellerResponse
     */
    public $GetPersonellerResult;

    /**
     * Constructor method for GetPersonellerResponse.
     *
     * @uses GetPersonellerResponse::setGetPersonellerResult()
     *
     * @param \StructType\PersonellerResponse $getPersonellerResult
     */
    public function __construct(\StructType\PersonellerResponse $getPersonellerResult = null)
    {
        $this
            ->setGetPersonellerResult($getPersonellerResult);
    }

    /**
     * Get GetPersonellerResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\PersonellerResponse|null
     */
    public function getGetPersonellerResult()
    {
        return isset($this->GetPersonellerResult) ? $this->GetPersonellerResult : null;
    }

    /**
     * Set GetPersonellerResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\PersonellerResponse $getPersonellerResult
     *
     * @return \StructType\GetPersonellerResponse
     */
    public function setGetPersonellerResult(\StructType\PersonellerResponse $getPersonellerResult = null)
    {
        if (is_null($getPersonellerResult) || (is_array($getPersonellerResult) && empty($getPersonellerResult))) {
            unset($this->GetPersonellerResult);
        } else {
            $this->GetPersonellerResult = $getPersonellerResult;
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
     * @return \StructType\GetPersonellerResponse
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
