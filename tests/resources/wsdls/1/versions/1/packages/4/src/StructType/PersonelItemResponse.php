<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for PersonelItemResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:PersonelItemResponse.
 */
class PersonelItemResponse extends ResponseBase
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
     * The AnaBilimDaliAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $AnaBilimDaliAdi;
    /**
     * The AnabilimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $AnabilimId;
    /**
     * The BirimAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimAdi;
    /**
     * The BirimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimId;
    /**
     * The BolumId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BolumId;
    /**
     * The BölümAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BölümAdi;
    /**
     * The Cinsiyet
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Cinsiyet;
    /**
     * The Dahili
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Dahili;
    /**
     * The DogumYili
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $DogumYili;
    /**
     * The Foto
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Foto;
    /**
     * The Gorevlendirme
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $Gorevlendirme;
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
     * The OgrenciNumarasi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OgrenciNumarasi;
    /**
     * The SicilNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SicilNo;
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
     * The Unvan
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Unvan;
    /**
     * The personelGuid
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $personelGuid;
    /**
     * The personelID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $personelID;

    /**
     * Constructor method for PersonelItemResponse.
     *
     * @uses PersonelItemResponse::setAd()
     * @uses PersonelItemResponse::setAdSoyad()
     * @uses PersonelItemResponse::setAnaBilimDaliAdi()
     * @uses PersonelItemResponse::setAnabilimId()
     * @uses PersonelItemResponse::setBirimAdi()
     * @uses PersonelItemResponse::setBirimId()
     * @uses PersonelItemResponse::setBolumId()
     * @uses PersonelItemResponse::setBölümAdi()
     * @uses PersonelItemResponse::setCinsiyet()
     * @uses PersonelItemResponse::setDahili()
     * @uses PersonelItemResponse::setDogumYili()
     * @uses PersonelItemResponse::setFoto()
     * @uses PersonelItemResponse::setGorevlendirme()
     * @uses PersonelItemResponse::setMail()
     * @uses PersonelItemResponse::setOgrenciNumarasi()
     * @uses PersonelItemResponse::setSicilNo()
     * @uses PersonelItemResponse::setSoyad()
     * @uses PersonelItemResponse::setTcKimlikNo()
     * @uses PersonelItemResponse::setUnvan()
     * @uses PersonelItemResponse::setPersonelGuid()
     * @uses PersonelItemResponse::setPersonelID()
     *
     * @param string $ad
     * @param string $adSoyad
     * @param string $anaBilimDaliAdi
     * @param string $anabilimId
     * @param string $birimAdi
     * @param string $birimId
     * @param string $bolumId
     * @param string $bölümAdi
     * @param string $cinsiyet
     * @param string $dahili
     * @param string $dogumYili
     * @param string $foto
     * @param bool   $gorevlendirme
     * @param string $mail
     * @param string $ogrenciNumarasi
     * @param string $sicilNo
     * @param string $soyad
     * @param string $tcKimlikNo
     * @param string $unvan
     * @param string $personelGuid
     * @param int    $personelID
     */
    public function __construct($ad = null, $adSoyad = null, $anaBilimDaliAdi = null, $anabilimId = null, $birimAdi = null, $birimId = null, $bolumId = null, $bölümAdi = null, $cinsiyet = null, $dahili = null, $dogumYili = null, $foto = null, $gorevlendirme = null, $mail = null, $ogrenciNumarasi = null, $sicilNo = null, $soyad = null, $tcKimlikNo = null, $unvan = null, $personelGuid = null, $personelID = null)
    {
        $this
            ->setAd($ad)
            ->setAdSoyad($adSoyad)
            ->setAnaBilimDaliAdi($anaBilimDaliAdi)
            ->setAnabilimId($anabilimId)
            ->setBirimAdi($birimAdi)
            ->setBirimId($birimId)
            ->setBolumId($bolumId)
            ->setBölümAdi($bölümAdi)
            ->setCinsiyet($cinsiyet)
            ->setDahili($dahili)
            ->setDogumYili($dogumYili)
            ->setFoto($foto)
            ->setGorevlendirme($gorevlendirme)
            ->setMail($mail)
            ->setOgrenciNumarasi($ogrenciNumarasi)
            ->setSicilNo($sicilNo)
            ->setSoyad($soyad)
            ->setTcKimlikNo($tcKimlikNo)
            ->setUnvan($unvan)
            ->setPersonelGuid($personelGuid)
            ->setPersonelID($personelID);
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
     * @return \StructType\PersonelItemResponse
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
     * @return \StructType\PersonelItemResponse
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
     * Get AnaBilimDaliAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAnaBilimDaliAdi()
    {
        return isset($this->AnaBilimDaliAdi) ? $this->AnaBilimDaliAdi : null;
    }

    /**
     * Set AnaBilimDaliAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $anaBilimDaliAdi
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setAnaBilimDaliAdi($anaBilimDaliAdi = null)
    {
        // validation for constraint: string
        if (!is_null($anaBilimDaliAdi) && !is_string($anaBilimDaliAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($anaBilimDaliAdi)), __LINE__);
        }
        if (is_null($anaBilimDaliAdi) || (is_array($anaBilimDaliAdi) && empty($anaBilimDaliAdi))) {
            unset($this->AnaBilimDaliAdi);
        } else {
            $this->AnaBilimDaliAdi = $anaBilimDaliAdi;
        }

        return $this;
    }

    /**
     * Get AnabilimId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAnabilimId()
    {
        return isset($this->AnabilimId) ? $this->AnabilimId : null;
    }

    /**
     * Set AnabilimId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $anabilimId
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setAnabilimId($anabilimId = null)
    {
        // validation for constraint: string
        if (!is_null($anabilimId) && !is_string($anabilimId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($anabilimId)), __LINE__);
        }
        if (is_null($anabilimId) || (is_array($anabilimId) && empty($anabilimId))) {
            unset($this->AnabilimId);
        } else {
            $this->AnabilimId = $anabilimId;
        }

        return $this;
    }

    /**
     * Get BirimAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimAdi()
    {
        return isset($this->BirimAdi) ? $this->BirimAdi : null;
    }

    /**
     * Set BirimAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimAdi
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setBirimAdi($birimAdi = null)
    {
        // validation for constraint: string
        if (!is_null($birimAdi) && !is_string($birimAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimAdi)), __LINE__);
        }
        if (is_null($birimAdi) || (is_array($birimAdi) && empty($birimAdi))) {
            unset($this->BirimAdi);
        } else {
            $this->BirimAdi = $birimAdi;
        }

        return $this;
    }

    /**
     * Get BirimId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimId()
    {
        return isset($this->BirimId) ? $this->BirimId : null;
    }

    /**
     * Set BirimId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimId
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setBirimId($birimId = null)
    {
        // validation for constraint: string
        if (!is_null($birimId) && !is_string($birimId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimId)), __LINE__);
        }
        if (is_null($birimId) || (is_array($birimId) && empty($birimId))) {
            unset($this->BirimId);
        } else {
            $this->BirimId = $birimId;
        }

        return $this;
    }

    /**
     * Get BolumId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBolumId()
    {
        return isset($this->BolumId) ? $this->BolumId : null;
    }

    /**
     * Set BolumId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $bolumId
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setBolumId($bolumId = null)
    {
        // validation for constraint: string
        if (!is_null($bolumId) && !is_string($bolumId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bolumId)), __LINE__);
        }
        if (is_null($bolumId) || (is_array($bolumId) && empty($bolumId))) {
            unset($this->BolumId);
        } else {
            $this->BolumId = $bolumId;
        }

        return $this;
    }

    /**
     * Get BölümAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBölümAdi()
    {
        return isset($this->BölümAdi) ? $this->BölümAdi : null;
    }

    /**
     * Set BölümAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $bölümAdi
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setBölümAdi($bölümAdi = null)
    {
        // validation for constraint: string
        if (!is_null($bölümAdi) && !is_string($bölümAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bölümAdi)), __LINE__);
        }
        if (is_null($bölümAdi) || (is_array($bölümAdi) && empty($bölümAdi))) {
            unset($this->BölümAdi);
        } else {
            $this->BölümAdi = $bölümAdi;
        }

        return $this;
    }

    /**
     * Get Cinsiyet value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCinsiyet()
    {
        return isset($this->Cinsiyet) ? $this->Cinsiyet : null;
    }

    /**
     * Set Cinsiyet value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $cinsiyet
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setCinsiyet($cinsiyet = null)
    {
        // validation for constraint: string
        if (!is_null($cinsiyet) && !is_string($cinsiyet)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($cinsiyet)), __LINE__);
        }
        if (is_null($cinsiyet) || (is_array($cinsiyet) && empty($cinsiyet))) {
            unset($this->Cinsiyet);
        } else {
            $this->Cinsiyet = $cinsiyet;
        }

        return $this;
    }

    /**
     * Get Dahili value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getDahili()
    {
        return isset($this->Dahili) ? $this->Dahili : null;
    }

    /**
     * Set Dahili value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $dahili
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setDahili($dahili = null)
    {
        // validation for constraint: string
        if (!is_null($dahili) && !is_string($dahili)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($dahili)), __LINE__);
        }
        if (is_null($dahili) || (is_array($dahili) && empty($dahili))) {
            unset($this->Dahili);
        } else {
            $this->Dahili = $dahili;
        }

        return $this;
    }

    /**
     * Get DogumYili value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getDogumYili()
    {
        return isset($this->DogumYili) ? $this->DogumYili : null;
    }

    /**
     * Set DogumYili value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $dogumYili
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setDogumYili($dogumYili = null)
    {
        // validation for constraint: string
        if (!is_null($dogumYili) && !is_string($dogumYili)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($dogumYili)), __LINE__);
        }
        if (is_null($dogumYili) || (is_array($dogumYili) && empty($dogumYili))) {
            unset($this->DogumYili);
        } else {
            $this->DogumYili = $dogumYili;
        }

        return $this;
    }

    /**
     * Get Foto value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getFoto()
    {
        return isset($this->Foto) ? $this->Foto : null;
    }

    /**
     * Set Foto value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $foto
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setFoto($foto = null)
    {
        // validation for constraint: string
        if (!is_null($foto) && !is_string($foto)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($foto)), __LINE__);
        }
        if (is_null($foto) || (is_array($foto) && empty($foto))) {
            unset($this->Foto);
        } else {
            $this->Foto = $foto;
        }

        return $this;
    }

    /**
     * Get Gorevlendirme value.
     *
     * @return bool|null
     */
    public function getGorevlendirme()
    {
        return $this->Gorevlendirme;
    }

    /**
     * Set Gorevlendirme value.
     *
     * @param bool $gorevlendirme
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setGorevlendirme($gorevlendirme = null)
    {
        $this->Gorevlendirme = $gorevlendirme;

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
     * @return \StructType\PersonelItemResponse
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
     * @return \StructType\PersonelItemResponse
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
     * Get SicilNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSicilNo()
    {
        return isset($this->SicilNo) ? $this->SicilNo : null;
    }

    /**
     * Set SicilNo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $sicilNo
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setSicilNo($sicilNo = null)
    {
        // validation for constraint: string
        if (!is_null($sicilNo) && !is_string($sicilNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sicilNo)), __LINE__);
        }
        if (is_null($sicilNo) || (is_array($sicilNo) && empty($sicilNo))) {
            unset($this->SicilNo);
        } else {
            $this->SicilNo = $sicilNo;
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
     * @return \StructType\PersonelItemResponse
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
     * @return \StructType\PersonelItemResponse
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
     * @return \StructType\PersonelItemResponse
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
     * Get personelGuid value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPersonelGuid()
    {
        return isset($this->personelGuid) ? $this->personelGuid : null;
    }

    /**
     * Set personelGuid value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $personelGuid
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setPersonelGuid($personelGuid = null)
    {
        // validation for constraint: string
        if (!is_null($personelGuid) && !is_string($personelGuid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($personelGuid)), __LINE__);
        }
        if (is_null($personelGuid) || (is_array($personelGuid) && empty($personelGuid))) {
            unset($this->personelGuid);
        } else {
            $this->personelGuid = $personelGuid;
        }

        return $this;
    }

    /**
     * Get personelID value.
     *
     * @return int|null
     */
    public function getPersonelID()
    {
        return $this->personelID;
    }

    /**
     * Set personelID value.
     *
     * @param int $personelID
     *
     * @return \StructType\PersonelItemResponse
     */
    public function setPersonelID($personelID = null)
    {
        // validation for constraint: int
        if (!is_null($personelID) && !is_numeric($personelID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($personelID)), __LINE__);
        }
        $this->personelID = $personelID;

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
     * @return \StructType\PersonelItemResponse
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
