<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteleriRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WebSiteleriRequest.
 */
class WebSiteleriRequest extends RequestBase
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
     * The activePage
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $activePage;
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
     * The recordsPerPage
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $recordsPerPage;
    /**
     * The url
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $url;
    /**
     * The ustFakulteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $ustFakulteID;

    /**
     * Constructor method for WebSiteleriRequest.
     *
     * @uses WebSiteleriRequest::setKullaniciAdi()
     * @uses WebSiteleriRequest::setSifre()
     * @uses WebSiteleriRequest::setActivePage()
     * @uses WebSiteleriRequest::setFakulteAdi()
     * @uses WebSiteleriRequest::setRecordsPerPage()
     * @uses WebSiteleriRequest::setUrl()
     * @uses WebSiteleriRequest::setUstFakulteID()
     *
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param int    $activePage
     * @param string $fakulteAdi
     * @param int    $recordsPerPage
     * @param string $url
     * @param int    $ustFakulteID
     */
    public function __construct($kullaniciAdi = null, $sifre = null, $activePage = null, $fakulteAdi = null, $recordsPerPage = null, $url = null, $ustFakulteID = null)
    {
        $this
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setActivePage($activePage)
            ->setFakulteAdi($fakulteAdi)
            ->setRecordsPerPage($recordsPerPage)
            ->setUrl($url)
            ->setUstFakulteID($ustFakulteID);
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
     * @return \StructType\WebSiteleriRequest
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
     * @return \StructType\WebSiteleriRequest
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
     * Get activePage value.
     *
     * @return int|null
     */
    public function getActivePage()
    {
        return $this->activePage;
    }

    /**
     * Set activePage value.
     *
     * @param int $activePage
     *
     * @return \StructType\WebSiteleriRequest
     */
    public function setActivePage($activePage = null)
    {
        // validation for constraint: int
        if (!is_null($activePage) && !is_numeric($activePage)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($activePage)), __LINE__);
        }
        $this->activePage = $activePage;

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
     * @return \StructType\WebSiteleriRequest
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
     * Get recordsPerPage value.
     *
     * @return int|null
     */
    public function getRecordsPerPage()
    {
        return $this->recordsPerPage;
    }

    /**
     * Set recordsPerPage value.
     *
     * @param int $recordsPerPage
     *
     * @return \StructType\WebSiteleriRequest
     */
    public function setRecordsPerPage($recordsPerPage = null)
    {
        // validation for constraint: int
        if (!is_null($recordsPerPage) && !is_numeric($recordsPerPage)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($recordsPerPage)), __LINE__);
        }
        $this->recordsPerPage = $recordsPerPage;

        return $this;
    }

    /**
     * Get url value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getUrl()
    {
        return isset($this->url) ? $this->url : null;
    }

    /**
     * Set url value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $url
     *
     * @return \StructType\WebSiteleriRequest
     */
    public function setUrl($url = null)
    {
        // validation for constraint: string
        if (!is_null($url) && !is_string($url)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($url)), __LINE__);
        }
        if (is_null($url) || (is_array($url) && empty($url))) {
            unset($this->url);
        } else {
            $this->url = $url;
        }

        return $this;
    }

    /**
     * Get ustFakulteID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getUstFakulteID()
    {
        return isset($this->ustFakulteID) ? $this->ustFakulteID : null;
    }

    /**
     * Set ustFakulteID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $ustFakulteID
     *
     * @return \StructType\WebSiteleriRequest
     */
    public function setUstFakulteID($ustFakulteID = null)
    {
        // validation for constraint: int
        if (!is_null($ustFakulteID) && !is_numeric($ustFakulteID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ustFakulteID)), __LINE__);
        }
        if (is_null($ustFakulteID) || (is_array($ustFakulteID) && empty($ustFakulteID))) {
            unset($this->ustFakulteID);
        } else {
            $this->ustFakulteID = $ustFakulteID;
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
     * @return \StructType\WebSiteleriRequest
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
