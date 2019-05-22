<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for IAS_PersonelGorevlerDVO StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:IAS_PersonelGorevlerDVO.
 */
class IAS_PersonelGorevlerDVO extends AbstractStructBase
{
    /**
     * The AltBirim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $AltBirim;
    /**
     * The Amir
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Amir;
    /**
     * The GorevSuresi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $GorevSuresi;
    /**
     * The GorevSuresiBirim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GorevSuresiBirim;
    /**
     * The Gorev_Is
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Gorev_Is;
    /**
     * The Tanim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Tanim;
    /**
     * The YerineBakacakPersonel
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $YerineBakacakPersonel;
    /**
     * The adSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $adSoyad;
    /**
     * The birimAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $birimAdi;
    /**
     * The dahiliTelefon
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $dahiliTelefon;
    /**
     * The ePosta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ePosta;
    /**
     * The resimUrl
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $resimUrl;
    /**
     * The unvan
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $unvan;

    /**
     * Constructor method for IAS_PersonelGorevlerDVO.
     *
     * @uses IAS_PersonelGorevlerDVO::setAltBirim()
     * @uses IAS_PersonelGorevlerDVO::setAmir()
     * @uses IAS_PersonelGorevlerDVO::setGorevSuresi()
     * @uses IAS_PersonelGorevlerDVO::setGorevSuresiBirim()
     * @uses IAS_PersonelGorevlerDVO::setGorev_Is()
     * @uses IAS_PersonelGorevlerDVO::setTanim()
     * @uses IAS_PersonelGorevlerDVO::setYerineBakacakPersonel()
     * @uses IAS_PersonelGorevlerDVO::setAdSoyad()
     * @uses IAS_PersonelGorevlerDVO::setBirimAdi()
     * @uses IAS_PersonelGorevlerDVO::setDahiliTelefon()
     * @uses IAS_PersonelGorevlerDVO::setEPosta()
     * @uses IAS_PersonelGorevlerDVO::setResimUrl()
     * @uses IAS_PersonelGorevlerDVO::setUnvan()
     *
     * @param string $altBirim
     * @param string $amir
     * @param int    $gorevSuresi
     * @param string $gorevSuresiBirim
     * @param string $gorev_Is
     * @param string $tanim
     * @param string $yerineBakacakPersonel
     * @param string $adSoyad
     * @param string $birimAdi
     * @param string $dahiliTelefon
     * @param string $ePosta
     * @param string $resimUrl
     * @param string $unvan
     */
    public function __construct($altBirim = null, $amir = null, $gorevSuresi = null, $gorevSuresiBirim = null, $gorev_Is = null, $tanim = null, $yerineBakacakPersonel = null, $adSoyad = null, $birimAdi = null, $dahiliTelefon = null, $ePosta = null, $resimUrl = null, $unvan = null)
    {
        $this
            ->setAltBirim($altBirim)
            ->setAmir($amir)
            ->setGorevSuresi($gorevSuresi)
            ->setGorevSuresiBirim($gorevSuresiBirim)
            ->setGorev_Is($gorev_Is)
            ->setTanim($tanim)
            ->setYerineBakacakPersonel($yerineBakacakPersonel)
            ->setAdSoyad($adSoyad)
            ->setBirimAdi($birimAdi)
            ->setDahiliTelefon($dahiliTelefon)
            ->setEPosta($ePosta)
            ->setResimUrl($resimUrl)
            ->setUnvan($unvan);
    }

    /**
     * Get AltBirim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAltBirim()
    {
        return isset($this->AltBirim) ? $this->AltBirim : null;
    }

    /**
     * Set AltBirim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $altBirim
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setAltBirim($altBirim = null)
    {
        // validation for constraint: string
        if (!is_null($altBirim) && !is_string($altBirim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($altBirim)), __LINE__);
        }
        if (is_null($altBirim) || (is_array($altBirim) && empty($altBirim))) {
            unset($this->AltBirim);
        } else {
            $this->AltBirim = $altBirim;
        }

        return $this;
    }

    /**
     * Get Amir value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAmir()
    {
        return isset($this->Amir) ? $this->Amir : null;
    }

    /**
     * Set Amir value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $amir
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setAmir($amir = null)
    {
        // validation for constraint: string
        if (!is_null($amir) && !is_string($amir)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($amir)), __LINE__);
        }
        if (is_null($amir) || (is_array($amir) && empty($amir))) {
            unset($this->Amir);
        } else {
            $this->Amir = $amir;
        }

        return $this;
    }

    /**
     * Get GorevSuresi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getGorevSuresi()
    {
        return isset($this->GorevSuresi) ? $this->GorevSuresi : null;
    }

    /**
     * Set GorevSuresi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $gorevSuresi
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setGorevSuresi($gorevSuresi = null)
    {
        // validation for constraint: int
        if (!is_null($gorevSuresi) && !is_numeric($gorevSuresi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($gorevSuresi)), __LINE__);
        }
        if (is_null($gorevSuresi) || (is_array($gorevSuresi) && empty($gorevSuresi))) {
            unset($this->GorevSuresi);
        } else {
            $this->GorevSuresi = $gorevSuresi;
        }

        return $this;
    }

    /**
     * Get GorevSuresiBirim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGorevSuresiBirim()
    {
        return isset($this->GorevSuresiBirim) ? $this->GorevSuresiBirim : null;
    }

    /**
     * Set GorevSuresiBirim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $gorevSuresiBirim
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setGorevSuresiBirim($gorevSuresiBirim = null)
    {
        // validation for constraint: string
        if (!is_null($gorevSuresiBirim) && !is_string($gorevSuresiBirim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($gorevSuresiBirim)), __LINE__);
        }
        if (is_null($gorevSuresiBirim) || (is_array($gorevSuresiBirim) && empty($gorevSuresiBirim))) {
            unset($this->GorevSuresiBirim);
        } else {
            $this->GorevSuresiBirim = $gorevSuresiBirim;
        }

        return $this;
    }

    /**
     * Get Gorev_Is value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGorev_Is()
    {
        return isset($this->Gorev_Is) ? $this->Gorev_Is : null;
    }

    /**
     * Set Gorev_Is value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $gorev_Is
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setGorev_Is($gorev_Is = null)
    {
        // validation for constraint: string
        if (!is_null($gorev_Is) && !is_string($gorev_Is)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($gorev_Is)), __LINE__);
        }
        if (is_null($gorev_Is) || (is_array($gorev_Is) && empty($gorev_Is))) {
            unset($this->Gorev_Is);
        } else {
            $this->Gorev_Is = $gorev_Is;
        }

        return $this;
    }

    /**
     * Get Tanim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTanim()
    {
        return isset($this->Tanim) ? $this->Tanim : null;
    }

    /**
     * Set Tanim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tanim
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setTanim($tanim = null)
    {
        // validation for constraint: string
        if (!is_null($tanim) && !is_string($tanim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tanim)), __LINE__);
        }
        if (is_null($tanim) || (is_array($tanim) && empty($tanim))) {
            unset($this->Tanim);
        } else {
            $this->Tanim = $tanim;
        }

        return $this;
    }

    /**
     * Get YerineBakacakPersonel value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getYerineBakacakPersonel()
    {
        return isset($this->YerineBakacakPersonel) ? $this->YerineBakacakPersonel : null;
    }

    /**
     * Set YerineBakacakPersonel value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $yerineBakacakPersonel
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setYerineBakacakPersonel($yerineBakacakPersonel = null)
    {
        // validation for constraint: string
        if (!is_null($yerineBakacakPersonel) && !is_string($yerineBakacakPersonel)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($yerineBakacakPersonel)), __LINE__);
        }
        if (is_null($yerineBakacakPersonel) || (is_array($yerineBakacakPersonel) && empty($yerineBakacakPersonel))) {
            unset($this->YerineBakacakPersonel);
        } else {
            $this->YerineBakacakPersonel = $yerineBakacakPersonel;
        }

        return $this;
    }

    /**
     * Get adSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAdSoyad()
    {
        return isset($this->adSoyad) ? $this->adSoyad : null;
    }

    /**
     * Set adSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $adSoyad
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setAdSoyad($adSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($adSoyad) && !is_string($adSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($adSoyad)), __LINE__);
        }
        if (is_null($adSoyad) || (is_array($adSoyad) && empty($adSoyad))) {
            unset($this->adSoyad);
        } else {
            $this->adSoyad = $adSoyad;
        }

        return $this;
    }

    /**
     * Get birimAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimAdi()
    {
        return isset($this->birimAdi) ? $this->birimAdi : null;
    }

    /**
     * Set birimAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimAdi
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setBirimAdi($birimAdi = null)
    {
        // validation for constraint: string
        if (!is_null($birimAdi) && !is_string($birimAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimAdi)), __LINE__);
        }
        if (is_null($birimAdi) || (is_array($birimAdi) && empty($birimAdi))) {
            unset($this->birimAdi);
        } else {
            $this->birimAdi = $birimAdi;
        }

        return $this;
    }

    /**
     * Get dahiliTelefon value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getDahiliTelefon()
    {
        return isset($this->dahiliTelefon) ? $this->dahiliTelefon : null;
    }

    /**
     * Set dahiliTelefon value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $dahiliTelefon
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setDahiliTelefon($dahiliTelefon = null)
    {
        // validation for constraint: string
        if (!is_null($dahiliTelefon) && !is_string($dahiliTelefon)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($dahiliTelefon)), __LINE__);
        }
        if (is_null($dahiliTelefon) || (is_array($dahiliTelefon) && empty($dahiliTelefon))) {
            unset($this->dahiliTelefon);
        } else {
            $this->dahiliTelefon = $dahiliTelefon;
        }

        return $this;
    }

    /**
     * Get ePosta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEPosta()
    {
        return isset($this->ePosta) ? $this->ePosta : null;
    }

    /**
     * Set ePosta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ePosta
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setEPosta($ePosta = null)
    {
        // validation for constraint: string
        if (!is_null($ePosta) && !is_string($ePosta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ePosta)), __LINE__);
        }
        if (is_null($ePosta) || (is_array($ePosta) && empty($ePosta))) {
            unset($this->ePosta);
        } else {
            $this->ePosta = $ePosta;
        }

        return $this;
    }

    /**
     * Get resimUrl value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getResimUrl()
    {
        return isset($this->resimUrl) ? $this->resimUrl : null;
    }

    /**
     * Set resimUrl value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $resimUrl
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setResimUrl($resimUrl = null)
    {
        // validation for constraint: string
        if (!is_null($resimUrl) && !is_string($resimUrl)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($resimUrl)), __LINE__);
        }
        if (is_null($resimUrl) || (is_array($resimUrl) && empty($resimUrl))) {
            unset($this->resimUrl);
        } else {
            $this->resimUrl = $resimUrl;
        }

        return $this;
    }

    /**
     * Get unvan value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getUnvan()
    {
        return isset($this->unvan) ? $this->unvan : null;
    }

    /**
     * Set unvan value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $unvan
     *
     * @return \StructType\IAS_PersonelGorevlerDVO
     */
    public function setUnvan($unvan = null)
    {
        // validation for constraint: string
        if (!is_null($unvan) && !is_string($unvan)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($unvan)), __LINE__);
        }
        if (is_null($unvan) || (is_array($unvan) && empty($unvan))) {
            unset($this->unvan);
        } else {
            $this->unvan = $unvan;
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
     * @return \StructType\IAS_PersonelGorevlerDVO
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
