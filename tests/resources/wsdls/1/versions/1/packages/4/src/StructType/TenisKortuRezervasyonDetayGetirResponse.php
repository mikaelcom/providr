<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TenisKortuRezervasyonDetayGetirResponse StructType.
 */
class TenisKortuRezervasyonDetayGetirResponse extends AbstractStructBase
{
    /**
     * The TenisKortuRezervasyonDetayGetirResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TenisKortuRezervasyonDetayResponse
     */
    public $TenisKortuRezervasyonDetayGetirResult;

    /**
     * Constructor method for TenisKortuRezervasyonDetayGetirResponse.
     *
     * @uses TenisKortuRezervasyonDetayGetirResponse::setTenisKortuRezervasyonDetayGetirResult()
     *
     * @param \StructType\TenisKortuRezervasyonDetayResponse $tenisKortuRezervasyonDetayGetirResult
     */
    public function __construct(\StructType\TenisKortuRezervasyonDetayResponse $tenisKortuRezervasyonDetayGetirResult = null)
    {
        $this
            ->setTenisKortuRezervasyonDetayGetirResult($tenisKortuRezervasyonDetayGetirResult);
    }

    /**
     * Get TenisKortuRezervasyonDetayGetirResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TenisKortuRezervasyonDetayResponse|null
     */
    public function getTenisKortuRezervasyonDetayGetirResult()
    {
        return isset($this->TenisKortuRezervasyonDetayGetirResult) ? $this->TenisKortuRezervasyonDetayGetirResult : null;
    }

    /**
     * Set TenisKortuRezervasyonDetayGetirResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\TenisKortuRezervasyonDetayResponse $tenisKortuRezervasyonDetayGetirResult
     *
     * @return \StructType\TenisKortuRezervasyonDetayGetirResponse
     */
    public function setTenisKortuRezervasyonDetayGetirResult(\StructType\TenisKortuRezervasyonDetayResponse $tenisKortuRezervasyonDetayGetirResult = null)
    {
        if (is_null($tenisKortuRezervasyonDetayGetirResult) || (is_array($tenisKortuRezervasyonDetayGetirResult) && empty($tenisKortuRezervasyonDetayGetirResult))) {
            unset($this->TenisKortuRezervasyonDetayGetirResult);
        } else {
            $this->TenisKortuRezervasyonDetayGetirResult = $tenisKortuRezervasyonDetayGetirResult;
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
     * @return \StructType\TenisKortuRezervasyonDetayGetirResponse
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
