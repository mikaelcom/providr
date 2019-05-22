<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetKartlarResponse StructType.
 */
class GetKartlarResponse extends AbstractStructBase
{
    /**
     * The GetKartlarResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfKullaniciKartlariResponse
     */
    public $GetKartlarResult;

    /**
     * Constructor method for GetKartlarResponse.
     *
     * @uses GetKartlarResponse::setGetKartlarResult()
     *
     * @param \ArrayType\ArrayOfKullaniciKartlariResponse $getKartlarResult
     */
    public function __construct(\ArrayType\ArrayOfKullaniciKartlariResponse $getKartlarResult = null)
    {
        $this
            ->setGetKartlarResult($getKartlarResult);
    }

    /**
     * Get GetKartlarResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfKullaniciKartlariResponse|null
     */
    public function getGetKartlarResult()
    {
        return isset($this->GetKartlarResult) ? $this->GetKartlarResult : null;
    }

    /**
     * Set GetKartlarResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfKullaniciKartlariResponse $getKartlarResult
     *
     * @return \StructType\GetKartlarResponse
     */
    public function setGetKartlarResult(\ArrayType\ArrayOfKullaniciKartlariResponse $getKartlarResult = null)
    {
        if (is_null($getKartlarResult) || (is_array($getKartlarResult) && empty($getKartlarResult))) {
            unset($this->GetKartlarResult);
        } else {
            $this->GetKartlarResult = $getKartlarResult;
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
     * @return \StructType\GetKartlarResponse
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
