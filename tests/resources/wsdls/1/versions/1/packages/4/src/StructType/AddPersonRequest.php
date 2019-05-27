<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AddPersonRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:AddPersonRequest.
 */
class AddPersonRequest extends RequestBase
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
     * The AdSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $AdSoyad;
    /**
     * The Checked
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $Checked;
    /**
     * The Mail
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Mail;
    /**
     * The Mesaj
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Mesaj;
    /**
     * The OgrenciNumarasi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OgrenciNumarasi;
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
     * Constructor method for AddPersonRequest.
     *
     * @uses AddPersonRequest::setAd()
     * @uses AddPersonRequest::setAdSoyad()
     * @uses AddPersonRequest::setChecked()
     * @uses AddPersonRequest::setMail()
     * @uses AddPersonRequest::setMesaj()
     * @uses AddPersonRequest::setOgrenciNumarasi()
     * @uses AddPersonRequest::setSoyad()
     * @uses AddPersonRequest::setTcKimlikNo()
     *
     * @param string $ad
     * @param string $adSoyad
     * @param bool   $checked
     * @param string $mail
     * @param string $mesaj
     * @param string $ogrenciNumarasi
     * @param string $soyad
     * @param string $tcKimlikNo
     */
    public function __construct($ad = null, $adSoyad = null, $checked = null, $mail = null, $mesaj = null, $ogrenciNumarasi = null, $soyad = null, $tcKimlikNo = null)
    {
        $this
            ->setAd($ad)
            ->setAdSoyad($adSoyad)
            ->setChecked($checked)
            ->setMail($mail)
            ->setMesaj($mesaj)
            ->setOgrenciNumarasi($ogrenciNumarasi)
            ->setSoyad($soyad)
            ->setTcKimlikNo($tcKimlikNo);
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
     * @return \StructType\AddPersonRequest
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
     * @return \StructType\AddPersonRequest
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
     * Get Checked value.
     *
     * @return bool|null
     */
    public function getChecked()
    {
        return $this->Checked;
    }

    /**
     * Set Checked value.
     *
     * @param bool $checked
     *
     * @return \StructType\AddPersonRequest
     */
    public function setChecked($checked = null)
    {
        $this->Checked = $checked;

        return $this;
    }

    /**
     * Get Mail value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMail()
    {
        return isset($this->Mail) ? $this->Mail : null;
    }

    /**
     * Set Mail value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $mail
     *
     * @return \StructType\AddPersonRequest
     */
    public function setMail($mail = null)
    {
        // validation for constraint: string
        if (!is_null($mail) && !is_string($mail)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($mail)), __LINE__);
        }
        if (is_null($mail) || (is_array($mail) && empty($mail))) {
            unset($this->Mail);
        } else {
            $this->Mail = $mail;
        }

        return $this;
    }

    /**
     * Get Mesaj value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMesaj()
    {
        return isset($this->Mesaj) ? $this->Mesaj : null;
    }

    /**
     * Set Mesaj value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $mesaj
     *
     * @return \StructType\AddPersonRequest
     */
    public function setMesaj($mesaj = null)
    {
        // validation for constraint: string
        if (!is_null($mesaj) && !is_string($mesaj)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($mesaj)), __LINE__);
        }
        if (is_null($mesaj) || (is_array($mesaj) && empty($mesaj))) {
            unset($this->Mesaj);
        } else {
            $this->Mesaj = $mesaj;
        }

        return $this;
    }

    /**
     * Get OgrenciNumarasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOgrenciNumarasi()
    {
        return isset($this->OgrenciNumarasi) ? $this->OgrenciNumarasi : null;
    }

    /**
     * Set OgrenciNumarasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ogrenciNumarasi
     *
     * @return \StructType\AddPersonRequest
     */
    public function setOgrenciNumarasi($ogrenciNumarasi = null)
    {
        // validation for constraint: string
        if (!is_null($ogrenciNumarasi) && !is_string($ogrenciNumarasi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ogrenciNumarasi)), __LINE__);
        }
        if (is_null($ogrenciNumarasi) || (is_array($ogrenciNumarasi) && empty($ogrenciNumarasi))) {
            unset($this->OgrenciNumarasi);
        } else {
            $this->OgrenciNumarasi = $ogrenciNumarasi;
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
     * @return \StructType\AddPersonRequest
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
     * @return \StructType\AddPersonRequest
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\AddPersonRequest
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
