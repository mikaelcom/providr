<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GoogleUserDelAddRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GoogleUserDelAddRequest.
 */
class GoogleUserDelAddRequest extends RequestBase
{
    /**
     * The Ad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Ad;
    /**
     * The BirimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $BirimId;
    /**
     * The Eposta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Eposta;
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
     * The Ou
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Ou;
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
     * The Soyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Soyad;
    /**
     * The TcKimlikNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TcKimlikNo;
    /**
     * The YeniEposta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $YeniEposta;
    /**
     * The YeniSifre
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $YeniSifre;

    /**
     * Constructor method for GoogleUserDelAddRequest.
     *
     * @uses GoogleUserDelAddRequest::setAd()
     * @uses GoogleUserDelAddRequest::setBirimId()
     * @uses GoogleUserDelAddRequest::setEposta()
     * @uses GoogleUserDelAddRequest::setKullaniciAdi()
     * @uses GoogleUserDelAddRequest::setOu()
     * @uses GoogleUserDelAddRequest::setSifre()
     * @uses GoogleUserDelAddRequest::setSoyad()
     * @uses GoogleUserDelAddRequest::setTcKimlikNo()
     * @uses GoogleUserDelAddRequest::setYeniEposta()
     * @uses GoogleUserDelAddRequest::setYeniSifre()
     *
     * @param string $ad
     * @param int    $birimId
     * @param string $eposta
     * @param string $kullaniciAdi
     * @param string $ou
     * @param string $sifre
     * @param string $soyad
     * @param string $tcKimlikNo
     * @param string $yeniEposta
     * @param string $yeniSifre
     */
    public function __construct($ad = null, $birimId = null, $eposta = null, $kullaniciAdi = null, $ou = null, $sifre = null, $soyad = null, $tcKimlikNo = null, $yeniEposta = null, $yeniSifre = null)
    {
        $this
            ->setAd($ad)
            ->setBirimId($birimId)
            ->setEposta($eposta)
            ->setKullaniciAdi($kullaniciAdi)
            ->setOu($ou)
            ->setSifre($sifre)
            ->setSoyad($soyad)
            ->setTcKimlikNo($tcKimlikNo)
            ->setYeniEposta($yeniEposta)
            ->setYeniSifre($yeniSifre);
    }

    /**
     * Get Ad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAd()
    {
        return isset($this->Ad) ? $this->Ad : null;
    }

    /**
     * Set Ad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ad
     *
     * @return \StructType\GoogleUserDelAddRequest
     */
    public function setAd($ad = null)
    {
        // validation for constraint: string
        if (!is_null($ad) && !is_string($ad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ad)), __LINE__);
        }
        if (is_null($ad) || (is_array($ad) && empty($ad))) {
            unset($this->Ad);
        } else {
            $this->Ad = $ad;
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
     * @return \StructType\GoogleUserDelAddRequest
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
     * Get Eposta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEposta()
    {
        return isset($this->Eposta) ? $this->Eposta : null;
    }

    /**
     * Set Eposta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eposta
     *
     * @return \StructType\GoogleUserDelAddRequest
     */
    public function setEposta($eposta = null)
    {
        // validation for constraint: string
        if (!is_null($eposta) && !is_string($eposta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eposta)), __LINE__);
        }
        if (is_null($eposta) || (is_array($eposta) && empty($eposta))) {
            unset($this->Eposta);
        } else {
            $this->Eposta = $eposta;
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
     * @return \StructType\GoogleUserDelAddRequest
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
     * Get Ou value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOu()
    {
        return isset($this->Ou) ? $this->Ou : null;
    }

    /**
     * Set Ou value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ou
     *
     * @return \StructType\GoogleUserDelAddRequest
     */
    public function setOu($ou = null)
    {
        // validation for constraint: string
        if (!is_null($ou) && !is_string($ou)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ou)), __LINE__);
        }
        if (is_null($ou) || (is_array($ou) && empty($ou))) {
            unset($this->Ou);
        } else {
            $this->Ou = $ou;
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
     * @return \StructType\GoogleUserDelAddRequest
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
     * Get Soyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSoyad()
    {
        return isset($this->Soyad) ? $this->Soyad : null;
    }

    /**
     * Set Soyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $soyad
     *
     * @return \StructType\GoogleUserDelAddRequest
     */
    public function setSoyad($soyad = null)
    {
        // validation for constraint: string
        if (!is_null($soyad) && !is_string($soyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($soyad)), __LINE__);
        }
        if (is_null($soyad) || (is_array($soyad) && empty($soyad))) {
            unset($this->Soyad);
        } else {
            $this->Soyad = $soyad;
        }

        return $this;
    }

    /**
     * Get TcKimlikNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTcKimlikNo()
    {
        return isset($this->TcKimlikNo) ? $this->TcKimlikNo : null;
    }

    /**
     * Set TcKimlikNo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tcKimlikNo
     *
     * @return \StructType\GoogleUserDelAddRequest
     */
    public function setTcKimlikNo($tcKimlikNo = null)
    {
        // validation for constraint: string
        if (!is_null($tcKimlikNo) && !is_string($tcKimlikNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tcKimlikNo)), __LINE__);
        }
        if (is_null($tcKimlikNo) || (is_array($tcKimlikNo) && empty($tcKimlikNo))) {
            unset($this->TcKimlikNo);
        } else {
            $this->TcKimlikNo = $tcKimlikNo;
        }

        return $this;
    }

    /**
     * Get YeniEposta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getYeniEposta()
    {
        return isset($this->YeniEposta) ? $this->YeniEposta : null;
    }

    /**
     * Set YeniEposta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $yeniEposta
     *
     * @return \StructType\GoogleUserDelAddRequest
     */
    public function setYeniEposta($yeniEposta = null)
    {
        // validation for constraint: string
        if (!is_null($yeniEposta) && !is_string($yeniEposta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($yeniEposta)), __LINE__);
        }
        if (is_null($yeniEposta) || (is_array($yeniEposta) && empty($yeniEposta))) {
            unset($this->YeniEposta);
        } else {
            $this->YeniEposta = $yeniEposta;
        }

        return $this;
    }

    /**
     * Get YeniSifre value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getYeniSifre()
    {
        return isset($this->YeniSifre) ? $this->YeniSifre : null;
    }

    /**
     * Set YeniSifre value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $yeniSifre
     *
     * @return \StructType\GoogleUserDelAddRequest
     */
    public function setYeniSifre($yeniSifre = null)
    {
        // validation for constraint: string
        if (!is_null($yeniSifre) && !is_string($yeniSifre)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($yeniSifre)), __LINE__);
        }
        if (is_null($yeniSifre) || (is_array($yeniSifre) && empty($yeniSifre))) {
            unset($this->YeniSifre);
        } else {
            $this->YeniSifre = $yeniSifre;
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
     * @return \StructType\GoogleUserDelAddRequest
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
