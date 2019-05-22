<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteYoneticisiEkleRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WebSiteYoneticisiEkleRequest.
 */
class WebSiteYoneticisiEkleRequest extends RequestBase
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
     * The fakulteAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $fakulteAdi;
    /**
     * The fakulteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $fakulteID;
    /**
     * The personelID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $personelID;

    /**
     * Constructor method for WebSiteYoneticisiEkleRequest.
     *
     * @uses WebSiteYoneticisiEkleRequest::setKullaniciAdi()
     * @uses WebSiteYoneticisiEkleRequest::setSifre()
     * @uses WebSiteYoneticisiEkleRequest::setFakulteAdi()
     * @uses WebSiteYoneticisiEkleRequest::setFakulteID()
     * @uses WebSiteYoneticisiEkleRequest::setPersonelID()
     *
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param string $fakulteAdi
     * @param int    $fakulteID
     * @param int    $personelID
     */
    public function __construct($kullaniciAdi = null, $sifre = null, $fakulteAdi = null, $fakulteID = null, $personelID = null)
    {
        $this
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setFakulteAdi($fakulteAdi)
            ->setFakulteID($fakulteID)
            ->setPersonelID($personelID);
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
     * @return \StructType\WebSiteYoneticisiEkleRequest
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
     * @return \StructType\WebSiteYoneticisiEkleRequest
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
     * Get fakulteAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getFakulteAdi()
    {
        return isset($this->fakulteAdi) ? $this->fakulteAdi : null;
    }

    /**
     * Set fakulteAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $fakulteAdi
     *
     * @return \StructType\WebSiteYoneticisiEkleRequest
     */
    public function setFakulteAdi($fakulteAdi = null)
    {
        // validation for constraint: string
        if (!is_null($fakulteAdi) && !is_string($fakulteAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($fakulteAdi)), __LINE__);
        }
        if (is_null($fakulteAdi) || (is_array($fakulteAdi) && empty($fakulteAdi))) {
            unset($this->fakulteAdi);
        } else {
            $this->fakulteAdi = $fakulteAdi;
        }

        return $this;
    }

    /**
     * Get fakulteID value.
     *
     * @return int|null
     */
    public function getFakulteID()
    {
        return $this->fakulteID;
    }

    /**
     * Set fakulteID value.
     *
     * @param int $fakulteID
     *
     * @return \StructType\WebSiteYoneticisiEkleRequest
     */
    public function setFakulteID($fakulteID = null)
    {
        // validation for constraint: int
        if (!is_null($fakulteID) && !is_numeric($fakulteID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($fakulteID)), __LINE__);
        }
        $this->fakulteID = $fakulteID;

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
     * @return \StructType\WebSiteYoneticisiEkleRequest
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
     * @return \StructType\WebSiteYoneticisiEkleRequest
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
