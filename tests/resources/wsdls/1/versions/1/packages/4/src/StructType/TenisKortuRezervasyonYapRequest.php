<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TenisKortuRezervasyonYapRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TenisKortuRezervasyonYapRequest.
 */
class TenisKortuRezervasyonYapRequest extends RequestBase
{
    /**
     * The KullaniciAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KullaniciAdi;
    /**
     * The Sifre
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Sifre;
    /**
     * The baslangicTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $baslangicTarihi;
    /**
     * The bitisTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $bitisTarihi;
    /**
     * The tcKimlik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $tcKimlik;
    /**
     * The tenisKortuID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $tenisKortuID;

    /**
     * Constructor method for TenisKortuRezervasyonYapRequest.
     *
     * @uses TenisKortuRezervasyonYapRequest::setKullaniciAdi()
     * @uses TenisKortuRezervasyonYapRequest::setSifre()
     * @uses TenisKortuRezervasyonYapRequest::setBaslangicTarihi()
     * @uses TenisKortuRezervasyonYapRequest::setBitisTarihi()
     * @uses TenisKortuRezervasyonYapRequest::setTcKimlik()
     * @uses TenisKortuRezervasyonYapRequest::setTenisKortuID()
     *
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param string $baslangicTarihi
     * @param string $bitisTarihi
     * @param string $tcKimlik
     * @param string $tenisKortuID
     */
    public function __construct($kullaniciAdi = null, $sifre = null, $baslangicTarihi = null, $bitisTarihi = null, $tcKimlik = null, $tenisKortuID = null)
    {
        $this
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setBaslangicTarihi($baslangicTarihi)
            ->setBitisTarihi($bitisTarihi)
            ->setTcKimlik($tcKimlik)
            ->setTenisKortuID($tenisKortuID);
    }

    /**
     * Get KullaniciAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKullaniciAdi()
    {
        return isset($this->KullaniciAdi) ? $this->KullaniciAdi : null;
    }

    /**
     * Set KullaniciAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kullaniciAdi
     *
     * @return \StructType\TenisKortuRezervasyonYapRequest
     */
    public function setKullaniciAdi($kullaniciAdi = null)
    {
        // validation for constraint: string
        if (!is_null($kullaniciAdi) && !is_string($kullaniciAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kullaniciAdi)), __LINE__);
        }
        if (is_null($kullaniciAdi) || (is_array($kullaniciAdi) && empty($kullaniciAdi))) {
            unset($this->KullaniciAdi);
        } else {
            $this->KullaniciAdi = $kullaniciAdi;
        }

        return $this;
    }

    /**
     * Get Sifre value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSifre()
    {
        return isset($this->Sifre) ? $this->Sifre : null;
    }

    /**
     * Set Sifre value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $sifre
     *
     * @return \StructType\TenisKortuRezervasyonYapRequest
     */
    public function setSifre($sifre = null)
    {
        // validation for constraint: string
        if (!is_null($sifre) && !is_string($sifre)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sifre)), __LINE__);
        }
        if (is_null($sifre) || (is_array($sifre) && empty($sifre))) {
            unset($this->Sifre);
        } else {
            $this->Sifre = $sifre;
        }

        return $this;
    }

    /**
     * Get baslangicTarihi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBaslangicTarihi()
    {
        return isset($this->baslangicTarihi) ? $this->baslangicTarihi : null;
    }

    /**
     * Set baslangicTarihi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $baslangicTarihi
     *
     * @return \StructType\TenisKortuRezervasyonYapRequest
     */
    public function setBaslangicTarihi($baslangicTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($baslangicTarihi) && !is_string($baslangicTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($baslangicTarihi)), __LINE__);
        }
        if (is_null($baslangicTarihi) || (is_array($baslangicTarihi) && empty($baslangicTarihi))) {
            unset($this->baslangicTarihi);
        } else {
            $this->baslangicTarihi = $baslangicTarihi;
        }

        return $this;
    }

    /**
     * Get bitisTarihi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBitisTarihi()
    {
        return isset($this->bitisTarihi) ? $this->bitisTarihi : null;
    }

    /**
     * Set bitisTarihi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $bitisTarihi
     *
     * @return \StructType\TenisKortuRezervasyonYapRequest
     */
    public function setBitisTarihi($bitisTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($bitisTarihi) && !is_string($bitisTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bitisTarihi)), __LINE__);
        }
        if (is_null($bitisTarihi) || (is_array($bitisTarihi) && empty($bitisTarihi))) {
            unset($this->bitisTarihi);
        } else {
            $this->bitisTarihi = $bitisTarihi;
        }

        return $this;
    }

    /**
     * Get tcKimlik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTcKimlik()
    {
        return isset($this->tcKimlik) ? $this->tcKimlik : null;
    }

    /**
     * Set tcKimlik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tcKimlik
     *
     * @return \StructType\TenisKortuRezervasyonYapRequest
     */
    public function setTcKimlik($tcKimlik = null)
    {
        // validation for constraint: string
        if (!is_null($tcKimlik) && !is_string($tcKimlik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tcKimlik)), __LINE__);
        }
        if (is_null($tcKimlik) || (is_array($tcKimlik) && empty($tcKimlik))) {
            unset($this->tcKimlik);
        } else {
            $this->tcKimlik = $tcKimlik;
        }

        return $this;
    }

    /**
     * Get tenisKortuID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTenisKortuID()
    {
        return isset($this->tenisKortuID) ? $this->tenisKortuID : null;
    }

    /**
     * Set tenisKortuID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tenisKortuID
     *
     * @return \StructType\TenisKortuRezervasyonYapRequest
     */
    public function setTenisKortuID($tenisKortuID = null)
    {
        // validation for constraint: string
        if (!is_null($tenisKortuID) && !is_string($tenisKortuID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tenisKortuID)), __LINE__);
        }
        if (is_null($tenisKortuID) || (is_array($tenisKortuID) && empty($tenisKortuID))) {
            unset($this->tenisKortuID);
        } else {
            $this->tenisKortuID = $tenisKortuID;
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
     * @return \StructType\TenisKortuRezervasyonYapRequest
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
