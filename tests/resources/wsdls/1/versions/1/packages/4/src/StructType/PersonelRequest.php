<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for PersonelRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:PersonelRequest.
 */
class PersonelRequest extends RequestBase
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
     * The AltBirimDahil
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $AltBirimDahil;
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
     * The EPosta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $EPosta;
    /**
     * The EpostaOnlyIsNull
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $EpostaOnlyIsNull;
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
     * The TcKimlikNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $TcKimlikNo;
    /**
     * The UnvanTipiId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $UnvanTipiId;
    /**
     * The Yil
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $Yil;

    /**
     * Constructor method for PersonelRequest.
     *
     * @uses PersonelRequest::setAdSoyad()
     * @uses PersonelRequest::setAltBirimDahil()
     * @uses PersonelRequest::setBirimId()
     * @uses PersonelRequest::setEPosta()
     * @uses PersonelRequest::setEpostaOnlyIsNull()
     * @uses PersonelRequest::setKullaniciAdi()
     * @uses PersonelRequest::setSifre()
     * @uses PersonelRequest::setTcKimlikNo()
     * @uses PersonelRequest::setUnvanTipiId()
     * @uses PersonelRequest::setYil()
     *
     * @param string $adSoyad
     * @param bool   $altBirimDahil
     * @param string $birimId
     * @param string $ePosta
     * @param bool   $epostaOnlyIsNull
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param int    $tcKimlikNo
     * @param int    $unvanTipiId
     * @param int    $yil
     */
    public function __construct($adSoyad = null, $altBirimDahil = null, $birimId = null, $ePosta = null, $epostaOnlyIsNull = null, $kullaniciAdi = null, $sifre = null, $tcKimlikNo = null, $unvanTipiId = null, $yil = null)
    {
        $this
            ->setAdSoyad($adSoyad)
            ->setAltBirimDahil($altBirimDahil)
            ->setBirimId($birimId)
            ->setEPosta($ePosta)
            ->setEpostaOnlyIsNull($epostaOnlyIsNull)
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setTcKimlikNo($tcKimlikNo)
            ->setUnvanTipiId($unvanTipiId)
            ->setYil($yil);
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
     * @return \StructType\PersonelRequest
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
     * Get AltBirimDahil value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getAltBirimDahil()
    {
        return isset($this->AltBirimDahil) ? $this->AltBirimDahil : null;
    }

    /**
     * Set AltBirimDahil value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $altBirimDahil
     *
     * @return \StructType\PersonelRequest
     */
    public function setAltBirimDahil($altBirimDahil = null)
    {
        if (is_null($altBirimDahil) || (is_array($altBirimDahil) && empty($altBirimDahil))) {
            unset($this->AltBirimDahil);
        } else {
            $this->AltBirimDahil = $altBirimDahil;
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
     * @return \StructType\PersonelRequest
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
     * @return \StructType\PersonelRequest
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
     * Get EpostaOnlyIsNull value.
     *
     * @return bool|null
     */
    public function getEpostaOnlyIsNull()
    {
        return $this->EpostaOnlyIsNull;
    }

    /**
     * Set EpostaOnlyIsNull value.
     *
     * @param bool $epostaOnlyIsNull
     *
     * @return \StructType\PersonelRequest
     */
    public function setEpostaOnlyIsNull($epostaOnlyIsNull = null)
    {
        $this->EpostaOnlyIsNull = $epostaOnlyIsNull;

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
     * @return \StructType\PersonelRequest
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
     * @return \StructType\PersonelRequest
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
     * Get TcKimlikNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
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
     * @param int $tcKimlikNo
     *
     * @return \StructType\PersonelRequest
     */
    public function setTcKimlikNo($tcKimlikNo = null)
    {
        // validation for constraint: int
        if (!is_null($tcKimlikNo) && !is_numeric($tcKimlikNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($tcKimlikNo)), __LINE__);
        }
        if (is_null($tcKimlikNo) || (is_array($tcKimlikNo) && empty($tcKimlikNo))) {
            unset($this->TcKimlikNo);
        } else {
            $this->TcKimlikNo = $tcKimlikNo;
        }

        return $this;
    }

    /**
     * Get UnvanTipiId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getUnvanTipiId()
    {
        return isset($this->UnvanTipiId) ? $this->UnvanTipiId : null;
    }

    /**
     * Set UnvanTipiId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $unvanTipiId
     *
     * @return \StructType\PersonelRequest
     */
    public function setUnvanTipiId($unvanTipiId = null)
    {
        // validation for constraint: int
        if (!is_null($unvanTipiId) && !is_numeric($unvanTipiId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($unvanTipiId)), __LINE__);
        }
        if (is_null($unvanTipiId) || (is_array($unvanTipiId) && empty($unvanTipiId))) {
            unset($this->UnvanTipiId);
        } else {
            $this->UnvanTipiId = $unvanTipiId;
        }

        return $this;
    }

    /**
     * Get Yil value.
     *
     * @return int|null
     */
    public function getYil()
    {
        return $this->Yil;
    }

    /**
     * Set Yil value.
     *
     * @param int $yil
     *
     * @return \StructType\PersonelRequest
     */
    public function setYil($yil = null)
    {
        // validation for constraint: int
        if (!is_null($yil) && !is_numeric($yil)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($yil)), __LINE__);
        }
        $this->Yil = $yil;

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
     * @return \StructType\PersonelRequest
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
