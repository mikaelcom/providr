<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteYetkiRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WebSiteYetkiRequest.
 */
class WebSiteYetkiRequest extends RequestBase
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
     * The fakulteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $fakulteID;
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
     * Constructor method for WebSiteYetkiRequest.
     *
     * @uses WebSiteYetkiRequest::setKullaniciAdi()
     * @uses WebSiteYetkiRequest::setSifre()
     * @uses WebSiteYetkiRequest::setFakulteID()
     * @uses WebSiteYetkiRequest::setPersonelGuid()
     *
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param int    $fakulteID
     * @param string $personelGuid
     */
    public function __construct($kullaniciAdi = null, $sifre = null, $fakulteID = null, $personelGuid = null)
    {
        $this
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setFakulteID($fakulteID)
            ->setPersonelGuid($personelGuid);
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
     * @return \StructType\WebSiteYetkiRequest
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
     * @return \StructType\WebSiteYetkiRequest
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
     * @return \StructType\WebSiteYetkiRequest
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
     * @return \StructType\WebSiteYetkiRequest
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\WebSiteYetkiRequest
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
