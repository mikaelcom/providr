<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TenisKortuRezervasyonListesiResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TenisKortuRezervasyonListesiResponse.
 */
class TenisKortuRezervasyonListesiResponse extends AbstractStructBase
{
    /**
     * The baslangicTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $baslangicTarihi;
    /**
     * The bitisTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $bitisTarihi;
    /**
     * The kapaliMi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $kapaliMi;
    /**
     * The mekanBaslik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $mekanBaslik;
    /**
     * The mekanID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $mekanID;
    /**
     * The rezervasyonMu
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $rezervasyonMu;
    /**
     * The tenisKortuBaslik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $tenisKortuBaslik;
    /**
     * The tenisKortuID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $tenisKortuID;

    /**
     * Constructor method for TenisKortuRezervasyonListesiResponse.
     *
     * @uses TenisKortuRezervasyonListesiResponse::setBaslangicTarihi()
     * @uses TenisKortuRezervasyonListesiResponse::setBitisTarihi()
     * @uses TenisKortuRezervasyonListesiResponse::setKapaliMi()
     * @uses TenisKortuRezervasyonListesiResponse::setMekanBaslik()
     * @uses TenisKortuRezervasyonListesiResponse::setMekanID()
     * @uses TenisKortuRezervasyonListesiResponse::setRezervasyonMu()
     * @uses TenisKortuRezervasyonListesiResponse::setTenisKortuBaslik()
     * @uses TenisKortuRezervasyonListesiResponse::setTenisKortuID()
     *
     * @param string $baslangicTarihi
     * @param string $bitisTarihi
     * @param bool   $kapaliMi
     * @param string $mekanBaslik
     * @param int    $mekanID
     * @param bool   $rezervasyonMu
     * @param string $tenisKortuBaslik
     * @param int    $tenisKortuID
     */
    public function __construct($baslangicTarihi = null, $bitisTarihi = null, $kapaliMi = null, $mekanBaslik = null, $mekanID = null, $rezervasyonMu = null, $tenisKortuBaslik = null, $tenisKortuID = null)
    {
        $this
            ->setBaslangicTarihi($baslangicTarihi)
            ->setBitisTarihi($bitisTarihi)
            ->setKapaliMi($kapaliMi)
            ->setMekanBaslik($mekanBaslik)
            ->setMekanID($mekanID)
            ->setRezervasyonMu($rezervasyonMu)
            ->setTenisKortuBaslik($tenisKortuBaslik)
            ->setTenisKortuID($tenisKortuID);
    }

    /**
     * Get baslangicTarihi value.
     *
     * @return string|null
     */
    public function getBaslangicTarihi()
    {
        return $this->baslangicTarihi;
    }

    /**
     * Set baslangicTarihi value.
     *
     * @param string $baslangicTarihi
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse
     */
    public function setBaslangicTarihi($baslangicTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($baslangicTarihi) && !is_string($baslangicTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($baslangicTarihi)), __LINE__);
        }
        $this->baslangicTarihi = $baslangicTarihi;

        return $this;
    }

    /**
     * Get bitisTarihi value.
     *
     * @return string|null
     */
    public function getBitisTarihi()
    {
        return $this->bitisTarihi;
    }

    /**
     * Set bitisTarihi value.
     *
     * @param string $bitisTarihi
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse
     */
    public function setBitisTarihi($bitisTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($bitisTarihi) && !is_string($bitisTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bitisTarihi)), __LINE__);
        }
        $this->bitisTarihi = $bitisTarihi;

        return $this;
    }

    /**
     * Get kapaliMi value.
     *
     * @return bool|null
     */
    public function getKapaliMi()
    {
        return $this->kapaliMi;
    }

    /**
     * Set kapaliMi value.
     *
     * @param bool $kapaliMi
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse
     */
    public function setKapaliMi($kapaliMi = null)
    {
        $this->kapaliMi = $kapaliMi;

        return $this;
    }

    /**
     * Get mekanBaslik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMekanBaslik()
    {
        return isset($this->mekanBaslik) ? $this->mekanBaslik : null;
    }

    /**
     * Set mekanBaslik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $mekanBaslik
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse
     */
    public function setMekanBaslik($mekanBaslik = null)
    {
        // validation for constraint: string
        if (!is_null($mekanBaslik) && !is_string($mekanBaslik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($mekanBaslik)), __LINE__);
        }
        if (is_null($mekanBaslik) || (is_array($mekanBaslik) && empty($mekanBaslik))) {
            unset($this->mekanBaslik);
        } else {
            $this->mekanBaslik = $mekanBaslik;
        }

        return $this;
    }

    /**
     * Get mekanID value.
     *
     * @return int|null
     */
    public function getMekanID()
    {
        return $this->mekanID;
    }

    /**
     * Set mekanID value.
     *
     * @param int $mekanID
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse
     */
    public function setMekanID($mekanID = null)
    {
        // validation for constraint: int
        if (!is_null($mekanID) && !is_numeric($mekanID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($mekanID)), __LINE__);
        }
        $this->mekanID = $mekanID;

        return $this;
    }

    /**
     * Get rezervasyonMu value.
     *
     * @return bool|null
     */
    public function getRezervasyonMu()
    {
        return $this->rezervasyonMu;
    }

    /**
     * Set rezervasyonMu value.
     *
     * @param bool $rezervasyonMu
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse
     */
    public function setRezervasyonMu($rezervasyonMu = null)
    {
        $this->rezervasyonMu = $rezervasyonMu;

        return $this;
    }

    /**
     * Get tenisKortuBaslik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTenisKortuBaslik()
    {
        return isset($this->tenisKortuBaslik) ? $this->tenisKortuBaslik : null;
    }

    /**
     * Set tenisKortuBaslik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tenisKortuBaslik
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse
     */
    public function setTenisKortuBaslik($tenisKortuBaslik = null)
    {
        // validation for constraint: string
        if (!is_null($tenisKortuBaslik) && !is_string($tenisKortuBaslik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tenisKortuBaslik)), __LINE__);
        }
        if (is_null($tenisKortuBaslik) || (is_array($tenisKortuBaslik) && empty($tenisKortuBaslik))) {
            unset($this->tenisKortuBaslik);
        } else {
            $this->tenisKortuBaslik = $tenisKortuBaslik;
        }

        return $this;
    }

    /**
     * Get tenisKortuID value.
     *
     * @return int|null
     */
    public function getTenisKortuID()
    {
        return $this->tenisKortuID;
    }

    /**
     * Set tenisKortuID value.
     *
     * @param int $tenisKortuID
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse
     */
    public function setTenisKortuID($tenisKortuID = null)
    {
        // validation for constraint: int
        if (!is_null($tenisKortuID) && !is_numeric($tenisKortuID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($tenisKortuID)), __LINE__);
        }
        $this->tenisKortuID = $tenisKortuID;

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
     * @return \StructType\TenisKortuRezervasyonListesiResponse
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
