<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KonferansRezervasyonYapRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KonferansRezervasyonYapRequest.
 */
class KonferansRezervasyonYapRequest extends RequestBase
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
     * The konferansID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $konferansID;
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
     * Constructor method for KonferansRezervasyonYapRequest.
     *
     * @uses KonferansRezervasyonYapRequest::setKullaniciAdi()
     * @uses KonferansRezervasyonYapRequest::setSifre()
     * @uses KonferansRezervasyonYapRequest::setKonferansID()
     * @uses KonferansRezervasyonYapRequest::setTcKimlik()
     *
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param string $konferansID
     * @param string $tcKimlik
     */
    public function __construct($kullaniciAdi = null, $sifre = null, $konferansID = null, $tcKimlik = null)
    {
        $this
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setKonferansID($konferansID)
            ->setTcKimlik($tcKimlik);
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
     * @return \StructType\KonferansRezervasyonYapRequest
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
     * @return \StructType\KonferansRezervasyonYapRequest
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
     * Get konferansID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKonferansID()
    {
        return isset($this->konferansID) ? $this->konferansID : null;
    }

    /**
     * Set konferansID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $konferansID
     *
     * @return \StructType\KonferansRezervasyonYapRequest
     */
    public function setKonferansID($konferansID = null)
    {
        // validation for constraint: string
        if (!is_null($konferansID) && !is_string($konferansID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($konferansID)), __LINE__);
        }
        if (is_null($konferansID) || (is_array($konferansID) && empty($konferansID))) {
            unset($this->konferansID);
        } else {
            $this->konferansID = $konferansID;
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
     * @return \StructType\KonferansRezervasyonYapRequest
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\KonferansRezervasyonYapRequest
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
