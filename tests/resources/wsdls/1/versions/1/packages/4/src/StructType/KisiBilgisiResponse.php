<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KisiBilgisiResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KisiBilgisiResponse.
 */
class KisiBilgisiResponse extends ResponseBase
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
     * The EPosta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $EPosta;
    /**
     * The Kategori
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Kategori;
    /**
     * The KimlikNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KimlikNo;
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
     * The Message
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Message;
    /**
     * The Notification
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Notification;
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
     * The Status
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $Status;
    /**
     * The YeniEPosta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $YeniEPosta;

    /**
     * Constructor method for KisiBilgisiResponse.
     *
     * @uses KisiBilgisiResponse::setAd()
     * @uses KisiBilgisiResponse::setEPosta()
     * @uses KisiBilgisiResponse::setKategori()
     * @uses KisiBilgisiResponse::setKimlikNo()
     * @uses KisiBilgisiResponse::setKullaniciAdi()
     * @uses KisiBilgisiResponse::setMessage()
     * @uses KisiBilgisiResponse::setNotification()
     * @uses KisiBilgisiResponse::setSifre()
     * @uses KisiBilgisiResponse::setSoyad()
     * @uses KisiBilgisiResponse::setStatus()
     * @uses KisiBilgisiResponse::setYeniEPosta()
     *
     * @param string $ad
     * @param string $ePosta
     * @param string $kategori
     * @param string $kimlikNo
     * @param string $kullaniciAdi
     * @param string $message
     * @param string $notification
     * @param string $sifre
     * @param string $soyad
     * @param bool   $status
     * @param string $yeniEPosta
     */
    public function __construct($ad = null, $ePosta = null, $kategori = null, $kimlikNo = null, $kullaniciAdi = null, $message = null, $notification = null, $sifre = null, $soyad = null, $status = null, $yeniEPosta = null)
    {
        $this
            ->setAd($ad)
            ->setEPosta($ePosta)
            ->setKategori($kategori)
            ->setKimlikNo($kimlikNo)
            ->setKullaniciAdi($kullaniciAdi)
            ->setMessage($message)
            ->setNotification($notification)
            ->setSifre($sifre)
            ->setSoyad($soyad)
            ->setStatus($status)
            ->setYeniEPosta($yeniEPosta);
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
     * @return \StructType\KisiBilgisiResponse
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
     * Get EPosta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEPosta()
    {
        return isset($this->EPosta) ? $this->EPosta : null;
    }

    /**
     * Set EPosta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ePosta
     *
     * @return \StructType\KisiBilgisiResponse
     */
    public function setEPosta($ePosta = null)
    {
        // validation for constraint: string
        if (!is_null($ePosta) && !is_string($ePosta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ePosta)), __LINE__);
        }
        if (is_null($ePosta) || (is_array($ePosta) && empty($ePosta))) {
            unset($this->EPosta);
        } else {
            $this->EPosta = $ePosta;
        }

        return $this;
    }

    /**
     * Get Kategori value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKategori()
    {
        return isset($this->Kategori) ? $this->Kategori : null;
    }

    /**
     * Set Kategori value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kategori
     *
     * @return \StructType\KisiBilgisiResponse
     */
    public function setKategori($kategori = null)
    {
        // validation for constraint: string
        if (!is_null($kategori) && !is_string($kategori)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kategori)), __LINE__);
        }
        if (is_null($kategori) || (is_array($kategori) && empty($kategori))) {
            unset($this->Kategori);
        } else {
            $this->Kategori = $kategori;
        }

        return $this;
    }

    /**
     * Get KimlikNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKimlikNo()
    {
        return isset($this->KimlikNo) ? $this->KimlikNo : null;
    }

    /**
     * Set KimlikNo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kimlikNo
     *
     * @return \StructType\KisiBilgisiResponse
     */
    public function setKimlikNo($kimlikNo = null)
    {
        // validation for constraint: string
        if (!is_null($kimlikNo) && !is_string($kimlikNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kimlikNo)), __LINE__);
        }
        if (is_null($kimlikNo) || (is_array($kimlikNo) && empty($kimlikNo))) {
            unset($this->KimlikNo);
        } else {
            $this->KimlikNo = $kimlikNo;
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
     * @return \StructType\KisiBilgisiResponse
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
     * Get Message value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMessage()
    {
        return isset($this->Message) ? $this->Message : null;
    }

    /**
     * Set Message value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $message
     *
     * @return \StructType\KisiBilgisiResponse
     */
    public function setMessage($message = null)
    {
        // validation for constraint: string
        if (!is_null($message) && !is_string($message)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($message)), __LINE__);
        }
        if (is_null($message) || (is_array($message) && empty($message))) {
            unset($this->Message);
        } else {
            $this->Message = $message;
        }

        return $this;
    }

    /**
     * Get Notification value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getNotification()
    {
        return isset($this->Notification) ? $this->Notification : null;
    }

    /**
     * Set Notification value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $notification
     *
     * @return \StructType\KisiBilgisiResponse
     */
    public function setNotification($notification = null)
    {
        // validation for constraint: string
        if (!is_null($notification) && !is_string($notification)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($notification)), __LINE__);
        }
        if (is_null($notification) || (is_array($notification) && empty($notification))) {
            unset($this->Notification);
        } else {
            $this->Notification = $notification;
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
     * @return \StructType\KisiBilgisiResponse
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
     * @return \StructType\KisiBilgisiResponse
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
     * Get Status value.
     *
     * @return bool|null
     */
    public function getStatus()
    {
        return $this->Status;
    }

    /**
     * Set Status value.
     *
     * @param bool $status
     *
     * @return \StructType\KisiBilgisiResponse
     */
    public function setStatus($status = null)
    {
        $this->Status = $status;

        return $this;
    }

    /**
     * Get YeniEPosta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getYeniEPosta()
    {
        return isset($this->YeniEPosta) ? $this->YeniEPosta : null;
    }

    /**
     * Set YeniEPosta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $yeniEPosta
     *
     * @return \StructType\KisiBilgisiResponse
     */
    public function setYeniEPosta($yeniEPosta = null)
    {
        // validation for constraint: string
        if (!is_null($yeniEPosta) && !is_string($yeniEPosta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($yeniEPosta)), __LINE__);
        }
        if (is_null($yeniEPosta) || (is_array($yeniEPosta) && empty($yeniEPosta))) {
            unset($this->YeniEPosta);
        } else {
            $this->YeniEPosta = $yeniEPosta;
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
     * @return \StructType\KisiBilgisiResponse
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
