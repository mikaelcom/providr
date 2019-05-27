<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteYetkiResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WebSiteYetkiResponse.
 */
class WebSiteYetkiResponse extends AbstractStructBase
{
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
     * The personelID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $personelID;
    /**
     * The personelResimUrl
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $personelResimUrl;

    /**
     * Constructor method for WebSiteYetkiResponse.
     *
     * @uses WebSiteYetkiResponse::setPersonelAdSoyad()
     * @uses WebSiteYetkiResponse::setPersonelID()
     * @uses WebSiteYetkiResponse::setPersonelResimUrl()
     *
     * @param string $personelAdSoyad
     * @param int    $personelID
     * @param string $personelResimUrl
     */
    public function __construct($personelAdSoyad = null, $personelID = null, $personelResimUrl = null)
    {
        $this
            ->setPersonelAdSoyad($personelAdSoyad)
            ->setPersonelID($personelID)
            ->setPersonelResimUrl($personelResimUrl);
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
     * @return \StructType\WebSiteYetkiResponse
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
     * @return \StructType\WebSiteYetkiResponse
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
     * Get personelResimUrl value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPersonelResimUrl()
    {
        return isset($this->personelResimUrl) ? $this->personelResimUrl : null;
    }

    /**
     * Set personelResimUrl value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $personelResimUrl
     *
     * @return \StructType\WebSiteYetkiResponse
     */
    public function setPersonelResimUrl($personelResimUrl = null)
    {
        // validation for constraint: string
        if (!is_null($personelResimUrl) && !is_string($personelResimUrl)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($personelResimUrl)), __LINE__);
        }
        if (is_null($personelResimUrl) || (is_array($personelResimUrl) && empty($personelResimUrl))) {
            unset($this->personelResimUrl);
        } else {
            $this->personelResimUrl = $personelResimUrl;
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
     * @return \StructType\WebSiteYetkiResponse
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
