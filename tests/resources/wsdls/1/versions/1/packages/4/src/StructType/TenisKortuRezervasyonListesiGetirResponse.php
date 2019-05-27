<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TenisKortuRezervasyonListesiGetirResponse StructType.
 */
class TenisKortuRezervasyonListesiGetirResponse extends AbstractStructBase
{
    /**
     * The TenisKortuRezervasyonListesiGetirResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TenisKortuRezervasyonResponse
     */
    public $TenisKortuRezervasyonListesiGetirResult;

    /**
     * Constructor method for TenisKortuRezervasyonListesiGetirResponse.
     *
     * @uses TenisKortuRezervasyonListesiGetirResponse::setTenisKortuRezervasyonListesiGetirResult()
     *
     * @param \StructType\TenisKortuRezervasyonResponse $tenisKortuRezervasyonListesiGetirResult
     */
    public function __construct(\StructType\TenisKortuRezervasyonResponse $tenisKortuRezervasyonListesiGetirResult = null)
    {
        $this
            ->setTenisKortuRezervasyonListesiGetirResult($tenisKortuRezervasyonListesiGetirResult);
    }

    /**
     * Get TenisKortuRezervasyonListesiGetirResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TenisKortuRezervasyonResponse|null
     */
    public function getTenisKortuRezervasyonListesiGetirResult()
    {
        return isset($this->TenisKortuRezervasyonListesiGetirResult) ? $this->TenisKortuRezervasyonListesiGetirResult : null;
    }

    /**
     * Set TenisKortuRezervasyonListesiGetirResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\TenisKortuRezervasyonResponse $tenisKortuRezervasyonListesiGetirResult
     *
     * @return \StructType\TenisKortuRezervasyonListesiGetirResponse
     */
    public function setTenisKortuRezervasyonListesiGetirResult(\StructType\TenisKortuRezervasyonResponse $tenisKortuRezervasyonListesiGetirResult = null)
    {
        if (is_null($tenisKortuRezervasyonListesiGetirResult) || (is_array($tenisKortuRezervasyonListesiGetirResult) && empty($tenisKortuRezervasyonListesiGetirResult))) {
            unset($this->TenisKortuRezervasyonListesiGetirResult);
        } else {
            $this->TenisKortuRezervasyonListesiGetirResult = $tenisKortuRezervasyonListesiGetirResult;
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
     * @return \StructType\TenisKortuRezervasyonListesiGetirResponse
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
