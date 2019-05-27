<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for PersonellerRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:PersonellerRequest.
 */
class PersonellerRequest extends RequestBase
{
    /**
     * The AdSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $AdSoyad;
    /**
     * The Birim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Birim;
    /**
     * The BirimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $BirimId;
    /**
     * The Bolum
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Bolum;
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
     * The Unvan
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Unvan;

    /**
     * Constructor method for PersonellerRequest.
     *
     * @uses PersonellerRequest::setAdSoyad()
     * @uses PersonellerRequest::setBirim()
     * @uses PersonellerRequest::setBirimId()
     * @uses PersonellerRequest::setBolum()
     * @uses PersonellerRequest::setKullaniciAdi()
     * @uses PersonellerRequest::setSifre()
     * @uses PersonellerRequest::setUnvan()
     *
     * @param string $adSoyad
     * @param string $birim
     * @param int    $birimId
     * @param string $bolum
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param string $unvan
     */
    public function __construct($adSoyad = null, $birim = null, $birimId = null, $bolum = null, $kullaniciAdi = null, $sifre = null, $unvan = null)
    {
        $this
            ->setAdSoyad($adSoyad)
            ->setBirim($birim)
            ->setBirimId($birimId)
            ->setBolum($bolum)
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setUnvan($unvan);
    }

    /**
     * Get AdSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAdSoyad()
    {
        return isset($this->AdSoyad) ? $this->AdSoyad : null;
    }

    /**
     * Set AdSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $adSoyad
     *
     * @return \StructType\PersonellerRequest
     */
    public function setAdSoyad($adSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($adSoyad) && !is_string($adSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($adSoyad)), __LINE__);
        }
        if (is_null($adSoyad) || (is_array($adSoyad) && empty($adSoyad))) {
            unset($this->AdSoyad);
        } else {
            $this->AdSoyad = $adSoyad;
        }

        return $this;
    }

    /**
     * Get Birim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirim()
    {
        return isset($this->Birim) ? $this->Birim : null;
    }

    /**
     * Set Birim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birim
     *
     * @return \StructType\PersonellerRequest
     */
    public function setBirim($birim = null)
    {
        // validation for constraint: string
        if (!is_null($birim) && !is_string($birim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birim)), __LINE__);
        }
        if (is_null($birim) || (is_array($birim) && empty($birim))) {
            unset($this->Birim);
        } else {
            $this->Birim = $birim;
        }

        return $this;
    }

    /**
     * Get BirimId value.
     *
     * @return int|null
     */
    public function getBirimId()
    {
        return $this->BirimId;
    }

    /**
     * Set BirimId value.
     *
     * @param int $birimId
     *
     * @return \StructType\PersonellerRequest
     */
    public function setBirimId($birimId = null)
    {
        // validation for constraint: int
        if (!is_null($birimId) && !is_numeric($birimId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($birimId)), __LINE__);
        }
        $this->BirimId = $birimId;

        return $this;
    }

    /**
     * Get Bolum value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBolum()
    {
        return isset($this->Bolum) ? $this->Bolum : null;
    }

    /**
     * Set Bolum value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $bolum
     *
     * @return \StructType\PersonellerRequest
     */
    public function setBolum($bolum = null)
    {
        // validation for constraint: string
        if (!is_null($bolum) && !is_string($bolum)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bolum)), __LINE__);
        }
        if (is_null($bolum) || (is_array($bolum) && empty($bolum))) {
            unset($this->Bolum);
        } else {
            $this->Bolum = $bolum;
        }

        return $this;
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
     * @return \StructType\PersonellerRequest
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
     * @return \StructType\PersonellerRequest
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
     * Get Unvan value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getUnvan()
    {
        return isset($this->Unvan) ? $this->Unvan : null;
    }

    /**
     * Set Unvan value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $unvan
     *
     * @return \StructType\PersonellerRequest
     */
    public function setUnvan($unvan = null)
    {
        // validation for constraint: string
        if (!is_null($unvan) && !is_string($unvan)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($unvan)), __LINE__);
        }
        if (is_null($unvan) || (is_array($unvan) && empty($unvan))) {
            unset($this->Unvan);
        } else {
            $this->Unvan = $unvan;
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
     * @return \StructType\PersonellerRequest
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
