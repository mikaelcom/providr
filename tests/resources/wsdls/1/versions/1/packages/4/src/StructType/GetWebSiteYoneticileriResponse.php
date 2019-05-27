<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetWebSiteYoneticileriResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GetWebSiteYoneticileriResponse.
 */
class GetWebSiteYoneticileriResponse extends AbstractStructBase
{
    /**
     * The ID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $ID;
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
     * The personelAdSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $personelAdSoyad;
    /**
     * The personelEPosta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $personelEPosta;
    /**
     * The personelID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $personelID;
    /**
     * The personelResim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $personelResim;
    /**
     * The GetWebSiteYoneticileriResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGetWebSiteYoneticileriResponse
     */
    public $GetWebSiteYoneticileriResult;

    /**
     * Constructor method for GetWebSiteYoneticileriResponse.
     *
     * @uses GetWebSiteYoneticileriResponse::setID()
     * @uses GetWebSiteYoneticileriResponse::setFakulteAdi()
     * @uses GetWebSiteYoneticileriResponse::setFakulteID()
     * @uses GetWebSiteYoneticileriResponse::setPersonelAdSoyad()
     * @uses GetWebSiteYoneticileriResponse::setPersonelEPosta()
     * @uses GetWebSiteYoneticileriResponse::setPersonelID()
     * @uses GetWebSiteYoneticileriResponse::setPersonelResim()
     * @uses GetWebSiteYoneticileriResponse::setGetWebSiteYoneticileriResult()
     *
     * @param int                                              $iD
     * @param string                                           $fakulteAdi
     * @param int                                              $fakulteID
     * @param string                                           $personelAdSoyad
     * @param string                                           $personelEPosta
     * @param int                                              $personelID
     * @param string                                           $personelResim
     * @param \ArrayType\ArrayOfGetWebSiteYoneticileriResponse $getWebSiteYoneticileriResult
     */
    public function __construct($iD = null, $fakulteAdi = null, $fakulteID = null, $personelAdSoyad = null, $personelEPosta = null, $personelID = null, $personelResim = null, \ArrayType\ArrayOfGetWebSiteYoneticileriResponse $getWebSiteYoneticileriResult = null)
    {
        $this
            ->setID($iD)
            ->setFakulteAdi($fakulteAdi)
            ->setFakulteID($fakulteID)
            ->setPersonelAdSoyad($personelAdSoyad)
            ->setPersonelEPosta($personelEPosta)
            ->setPersonelID($personelID)
            ->setPersonelResim($personelResim)
            ->setGetWebSiteYoneticileriResult($getWebSiteYoneticileriResult);
    }

    /**
     * Get ID value.
     *
     * @return int|null
     */
    public function getID()
    {
        return $this->ID;
    }

    /**
     * Set ID value.
     *
     * @param int $iD
     *
     * @return \StructType\GetWebSiteYoneticileriResponse
     */
    public function setID($iD = null)
    {
        // validation for constraint: int
        if (!is_null($iD) && !is_numeric($iD)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($iD)), __LINE__);
        }
        $this->ID = $iD;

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
     * @return \StructType\GetWebSiteYoneticileriResponse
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
     * @return \StructType\GetWebSiteYoneticileriResponse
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
     * Get personelAdSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPersonelAdSoyad()
    {
        return isset($this->personelAdSoyad) ? $this->personelAdSoyad : null;
    }

    /**
     * Set personelAdSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $personelAdSoyad
     *
     * @return \StructType\GetWebSiteYoneticileriResponse
     */
    public function setPersonelAdSoyad($personelAdSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($personelAdSoyad) && !is_string($personelAdSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($personelAdSoyad)), __LINE__);
        }
        if (is_null($personelAdSoyad) || (is_array($personelAdSoyad) && empty($personelAdSoyad))) {
            unset($this->personelAdSoyad);
        } else {
            $this->personelAdSoyad = $personelAdSoyad;
        }

        return $this;
    }

    /**
     * Get personelEPosta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPersonelEPosta()
    {
        return isset($this->personelEPosta) ? $this->personelEPosta : null;
    }

    /**
     * Set personelEPosta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $personelEPosta
     *
     * @return \StructType\GetWebSiteYoneticileriResponse
     */
    public function setPersonelEPosta($personelEPosta = null)
    {
        // validation for constraint: string
        if (!is_null($personelEPosta) && !is_string($personelEPosta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($personelEPosta)), __LINE__);
        }
        if (is_null($personelEPosta) || (is_array($personelEPosta) && empty($personelEPosta))) {
            unset($this->personelEPosta);
        } else {
            $this->personelEPosta = $personelEPosta;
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
     * @return \StructType\GetWebSiteYoneticileriResponse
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
     * Get personelResim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPersonelResim()
    {
        return isset($this->personelResim) ? $this->personelResim : null;
    }

    /**
     * Set personelResim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $personelResim
     *
     * @return \StructType\GetWebSiteYoneticileriResponse
     */
    public function setPersonelResim($personelResim = null)
    {
        // validation for constraint: string
        if (!is_null($personelResim) && !is_string($personelResim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($personelResim)), __LINE__);
        }
        if (is_null($personelResim) || (is_array($personelResim) && empty($personelResim))) {
            unset($this->personelResim);
        } else {
            $this->personelResim = $personelResim;
        }

        return $this;
    }

    /**
     * Get GetWebSiteYoneticileriResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGetWebSiteYoneticileriResponse|null
     */
    public function getGetWebSiteYoneticileriResult()
    {
        return isset($this->GetWebSiteYoneticileriResult) ? $this->GetWebSiteYoneticileriResult : null;
    }

    /**
     * Set GetWebSiteYoneticileriResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGetWebSiteYoneticileriResponse $getWebSiteYoneticileriResult
     *
     * @return \StructType\GetWebSiteYoneticileriResponse
     */
    public function setGetWebSiteYoneticileriResult(\ArrayType\ArrayOfGetWebSiteYoneticileriResponse $getWebSiteYoneticileriResult = null)
    {
        if (is_null($getWebSiteYoneticileriResult) || (is_array($getWebSiteYoneticileriResult) && empty($getWebSiteYoneticileriResult))) {
            unset($this->GetWebSiteYoneticileriResult);
        } else {
            $this->GetWebSiteYoneticileriResult = $getWebSiteYoneticileriResult;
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
     * @return \StructType\GetWebSiteYoneticileriResponse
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
