<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KurulKomisyonPersonelRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KurulKomisyonPersonelRequest.
 */
class KurulKomisyonPersonelRequest extends RequestBase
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
     * The KurulKomisyonGorevKod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonGorevKod;
    /**
     * The KurulKomisyonTanimKod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonTanimKod;
    /**
     * The KurulKomisyonTipKod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonTipKod;
    /**
     * The PersonelId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $PersonelId;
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
     * Constructor method for KurulKomisyonPersonelRequest.
     *
     * @uses KurulKomisyonPersonelRequest::setKullaniciAdi()
     * @uses KurulKomisyonPersonelRequest::setKurulKomisyonGorevKod()
     * @uses KurulKomisyonPersonelRequest::setKurulKomisyonTanimKod()
     * @uses KurulKomisyonPersonelRequest::setKurulKomisyonTipKod()
     * @uses KurulKomisyonPersonelRequest::setPersonelId()
     * @uses KurulKomisyonPersonelRequest::setSifre()
     *
     * @param string $kullaniciAdi
     * @param string $kurulKomisyonGorevKod
     * @param string $kurulKomisyonTanimKod
     * @param string $kurulKomisyonTipKod
     * @param string $personelId
     * @param string $sifre
     */
    public function __construct($kullaniciAdi = null, $kurulKomisyonGorevKod = null, $kurulKomisyonTanimKod = null, $kurulKomisyonTipKod = null, $personelId = null, $sifre = null)
    {
        $this
            ->setKullaniciAdi($kullaniciAdi)
            ->setKurulKomisyonGorevKod($kurulKomisyonGorevKod)
            ->setKurulKomisyonTanimKod($kurulKomisyonTanimKod)
            ->setKurulKomisyonTipKod($kurulKomisyonTipKod)
            ->setPersonelId($personelId)
            ->setSifre($sifre);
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
     * @return \StructType\KurulKomisyonPersonelRequest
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
     * Get KurulKomisyonGorevKod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonGorevKod()
    {
        return isset($this->KurulKomisyonGorevKod) ? $this->KurulKomisyonGorevKod : null;
    }

    /**
     * Set KurulKomisyonGorevKod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonGorevKod
     *
     * @return \StructType\KurulKomisyonPersonelRequest
     */
    public function setKurulKomisyonGorevKod($kurulKomisyonGorevKod = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonGorevKod) && !is_string($kurulKomisyonGorevKod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonGorevKod)), __LINE__);
        }
        if (is_null($kurulKomisyonGorevKod) || (is_array($kurulKomisyonGorevKod) && empty($kurulKomisyonGorevKod))) {
            unset($this->KurulKomisyonGorevKod);
        } else {
            $this->KurulKomisyonGorevKod = $kurulKomisyonGorevKod;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonTanimKod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonTanimKod()
    {
        return isset($this->KurulKomisyonTanimKod) ? $this->KurulKomisyonTanimKod : null;
    }

    /**
     * Set KurulKomisyonTanimKod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonTanimKod
     *
     * @return \StructType\KurulKomisyonPersonelRequest
     */
    public function setKurulKomisyonTanimKod($kurulKomisyonTanimKod = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonTanimKod) && !is_string($kurulKomisyonTanimKod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonTanimKod)), __LINE__);
        }
        if (is_null($kurulKomisyonTanimKod) || (is_array($kurulKomisyonTanimKod) && empty($kurulKomisyonTanimKod))) {
            unset($this->KurulKomisyonTanimKod);
        } else {
            $this->KurulKomisyonTanimKod = $kurulKomisyonTanimKod;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonTipKod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonTipKod()
    {
        return isset($this->KurulKomisyonTipKod) ? $this->KurulKomisyonTipKod : null;
    }

    /**
     * Set KurulKomisyonTipKod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonTipKod
     *
     * @return \StructType\KurulKomisyonPersonelRequest
     */
    public function setKurulKomisyonTipKod($kurulKomisyonTipKod = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonTipKod) && !is_string($kurulKomisyonTipKod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonTipKod)), __LINE__);
        }
        if (is_null($kurulKomisyonTipKod) || (is_array($kurulKomisyonTipKod) && empty($kurulKomisyonTipKod))) {
            unset($this->KurulKomisyonTipKod);
        } else {
            $this->KurulKomisyonTipKod = $kurulKomisyonTipKod;
        }

        return $this;
    }

    /**
     * Get PersonelId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPersonelId()
    {
        return isset($this->PersonelId) ? $this->PersonelId : null;
    }

    /**
     * Set PersonelId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $personelId
     *
     * @return \StructType\KurulKomisyonPersonelRequest
     */
    public function setPersonelId($personelId = null)
    {
        // validation for constraint: string
        if (!is_null($personelId) && !is_string($personelId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($personelId)), __LINE__);
        }
        if (is_null($personelId) || (is_array($personelId) && empty($personelId))) {
            unset($this->PersonelId);
        } else {
            $this->PersonelId = $personelId;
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
     * @return \StructType\KurulKomisyonPersonelRequest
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\KurulKomisyonPersonelRequest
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
