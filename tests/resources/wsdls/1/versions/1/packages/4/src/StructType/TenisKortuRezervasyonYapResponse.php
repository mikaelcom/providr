<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TenisKortuRezervasyonYapResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TenisKortuRezervasyonYapResponse.
 */
class TenisKortuRezervasyonYapResponse extends AbstractStructBase
{
    /**
     * The basarili
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $basarili;
    /**
     * The hataMesaji
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $hataMesaji;
    /**
     * The rezervID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $rezervID;
    /**
     * The TenisKortuRezervasyonYapResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TenisKortuRezervasyonYapResponse
     */
    public $TenisKortuRezervasyonYapResult;

    /**
     * Constructor method for TenisKortuRezervasyonYapResponse.
     *
     * @uses TenisKortuRezervasyonYapResponse::setBasarili()
     * @uses TenisKortuRezervasyonYapResponse::setHataMesaji()
     * @uses TenisKortuRezervasyonYapResponse::setRezervID()
     * @uses TenisKortuRezervasyonYapResponse::setTenisKortuRezervasyonYapResult()
     *
     * @param bool                                         $basarili
     * @param string                                       $hataMesaji
     * @param int                                          $rezervID
     * @param \StructType\TenisKortuRezervasyonYapResponse $tenisKortuRezervasyonYapResult
     */
    public function __construct($basarili = null, $hataMesaji = null, $rezervID = null, \StructType\TenisKortuRezervasyonYapResponse $tenisKortuRezervasyonYapResult = null)
    {
        $this
            ->setBasarili($basarili)
            ->setHataMesaji($hataMesaji)
            ->setRezervID($rezervID)
            ->setTenisKortuRezervasyonYapResult($tenisKortuRezervasyonYapResult);
    }

    /**
     * Get basarili value.
     *
     * @return bool|null
     */
    public function getBasarili()
    {
        return $this->basarili;
    }

    /**
     * Set basarili value.
     *
     * @param bool $basarili
     *
     * @return \StructType\TenisKortuRezervasyonYapResponse
     */
    public function setBasarili($basarili = null)
    {
        $this->basarili = $basarili;

        return $this;
    }

    /**
     * Get hataMesaji value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getHataMesaji()
    {
        return isset($this->hataMesaji) ? $this->hataMesaji : null;
    }

    /**
     * Set hataMesaji value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $hataMesaji
     *
     * @return \StructType\TenisKortuRezervasyonYapResponse
     */
    public function setHataMesaji($hataMesaji = null)
    {
        // validation for constraint: string
        if (!is_null($hataMesaji) && !is_string($hataMesaji)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($hataMesaji)), __LINE__);
        }
        if (is_null($hataMesaji) || (is_array($hataMesaji) && empty($hataMesaji))) {
            unset($this->hataMesaji);
        } else {
            $this->hataMesaji = $hataMesaji;
        }

        return $this;
    }

    /**
     * Get rezervID value.
     *
     * @return int|null
     */
    public function getRezervID()
    {
        return $this->rezervID;
    }

    /**
     * Set rezervID value.
     *
     * @param int $rezervID
     *
     * @return \StructType\TenisKortuRezervasyonYapResponse
     */
    public function setRezervID($rezervID = null)
    {
        // validation for constraint: int
        if (!is_null($rezervID) && !is_numeric($rezervID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($rezervID)), __LINE__);
        }
        $this->rezervID = $rezervID;

        return $this;
    }

    /**
     * Get TenisKortuRezervasyonYapResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TenisKortuRezervasyonYapResponse|null
     */
    public function getTenisKortuRezervasyonYapResult()
    {
        return isset($this->TenisKortuRezervasyonYapResult) ? $this->TenisKortuRezervasyonYapResult : null;
    }

    /**
     * Set TenisKortuRezervasyonYapResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\TenisKortuRezervasyonYapResponse $tenisKortuRezervasyonYapResult
     *
     * @return \StructType\TenisKortuRezervasyonYapResponse
     */
    public function setTenisKortuRezervasyonYapResult(\StructType\TenisKortuRezervasyonYapResponse $tenisKortuRezervasyonYapResult = null)
    {
        if (is_null($tenisKortuRezervasyonYapResult) || (is_array($tenisKortuRezervasyonYapResult) && empty($tenisKortuRezervasyonYapResult))) {
            unset($this->TenisKortuRezervasyonYapResult);
        } else {
            $this->TenisKortuRezervasyonYapResult = $tenisKortuRezervasyonYapResult;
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
     * @return \StructType\TenisKortuRezervasyonYapResponse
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
