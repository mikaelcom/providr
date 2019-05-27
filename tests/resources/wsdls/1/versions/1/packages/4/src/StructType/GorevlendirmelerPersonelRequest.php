<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GorevlendirmelerPersonelRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GorevlendirmelerPersonelRequest.
 */
class GorevlendirmelerPersonelRequest extends RequestBase
{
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
     * The GorevlendirildigiBirimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GorevlendirildigiBirimId;
    /**
     * The GorevlendirmeMaddesiId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GorevlendirmeMaddesiId;
    /**
     * The IdariGorevId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $IdariGorevId;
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
     * Constructor method for GorevlendirmelerPersonelRequest.
     *
     * @uses GorevlendirmelerPersonelRequest::setEPosta()
     * @uses GorevlendirmelerPersonelRequest::setGorevlendirildigiBirimId()
     * @uses GorevlendirmelerPersonelRequest::setGorevlendirmeMaddesiId()
     * @uses GorevlendirmelerPersonelRequest::setIdariGorevId()
     * @uses GorevlendirmelerPersonelRequest::setKullaniciAdi()
     * @uses GorevlendirmelerPersonelRequest::setPersonelId()
     * @uses GorevlendirmelerPersonelRequest::setSifre()
     *
     * @param string $ePosta
     * @param string $gorevlendirildigiBirimId
     * @param string $gorevlendirmeMaddesiId
     * @param string $idariGorevId
     * @param string $kullaniciAdi
     * @param string $personelId
     * @param string $sifre
     */
    public function __construct($ePosta = null, $gorevlendirildigiBirimId = null, $gorevlendirmeMaddesiId = null, $idariGorevId = null, $kullaniciAdi = null, $personelId = null, $sifre = null)
    {
        $this
            ->setEPosta($ePosta)
            ->setGorevlendirildigiBirimId($gorevlendirildigiBirimId)
            ->setGorevlendirmeMaddesiId($gorevlendirmeMaddesiId)
            ->setIdariGorevId($idariGorevId)
            ->setKullaniciAdi($kullaniciAdi)
            ->setPersonelId($personelId)
            ->setSifre($sifre);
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
     * @return \StructType\GorevlendirmelerPersonelRequest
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
     * Get GorevlendirildigiBirimId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGorevlendirildigiBirimId()
    {
        return isset($this->GorevlendirildigiBirimId) ? $this->GorevlendirildigiBirimId : null;
    }

    /**
     * Set GorevlendirildigiBirimId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $gorevlendirildigiBirimId
     *
     * @return \StructType\GorevlendirmelerPersonelRequest
     */
    public function setGorevlendirildigiBirimId($gorevlendirildigiBirimId = null)
    {
        // validation for constraint: string
        if (!is_null($gorevlendirildigiBirimId) && !is_string($gorevlendirildigiBirimId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($gorevlendirildigiBirimId)), __LINE__);
        }
        if (is_null($gorevlendirildigiBirimId) || (is_array($gorevlendirildigiBirimId) && empty($gorevlendirildigiBirimId))) {
            unset($this->GorevlendirildigiBirimId);
        } else {
            $this->GorevlendirildigiBirimId = $gorevlendirildigiBirimId;
        }

        return $this;
    }

    /**
     * Get GorevlendirmeMaddesiId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGorevlendirmeMaddesiId()
    {
        return isset($this->GorevlendirmeMaddesiId) ? $this->GorevlendirmeMaddesiId : null;
    }

    /**
     * Set GorevlendirmeMaddesiId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $gorevlendirmeMaddesiId
     *
     * @return \StructType\GorevlendirmelerPersonelRequest
     */
    public function setGorevlendirmeMaddesiId($gorevlendirmeMaddesiId = null)
    {
        // validation for constraint: string
        if (!is_null($gorevlendirmeMaddesiId) && !is_string($gorevlendirmeMaddesiId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($gorevlendirmeMaddesiId)), __LINE__);
        }
        if (is_null($gorevlendirmeMaddesiId) || (is_array($gorevlendirmeMaddesiId) && empty($gorevlendirmeMaddesiId))) {
            unset($this->GorevlendirmeMaddesiId);
        } else {
            $this->GorevlendirmeMaddesiId = $gorevlendirmeMaddesiId;
        }

        return $this;
    }

    /**
     * Get IdariGorevId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getIdariGorevId()
    {
        return isset($this->IdariGorevId) ? $this->IdariGorevId : null;
    }

    /**
     * Set IdariGorevId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $idariGorevId
     *
     * @return \StructType\GorevlendirmelerPersonelRequest
     */
    public function setIdariGorevId($idariGorevId = null)
    {
        // validation for constraint: string
        if (!is_null($idariGorevId) && !is_string($idariGorevId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($idariGorevId)), __LINE__);
        }
        if (is_null($idariGorevId) || (is_array($idariGorevId) && empty($idariGorevId))) {
            unset($this->IdariGorevId);
        } else {
            $this->IdariGorevId = $idariGorevId;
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
     * @return \StructType\GorevlendirmelerPersonelRequest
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
     * @return \StructType\GorevlendirmelerPersonelRequest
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
     * @return \StructType\GorevlendirmelerPersonelRequest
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
     * @return \StructType\GorevlendirmelerPersonelRequest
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
