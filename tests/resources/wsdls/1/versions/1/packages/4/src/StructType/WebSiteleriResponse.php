<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteleriResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WebSiteleriResponse.
 */
class WebSiteleriResponse extends AbstractStructBase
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
     * The tip
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $tip;
    /**
     * The totalPages
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var float
     */
    public $totalPages;
    /**
     * The totalRecords
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $totalRecords;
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
     * The ustBirimID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $ustBirimID;
    /**
     * The ustFakulteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $ustFakulteID;
    /**
     * The ustUrl
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ustUrl;

    /**
     * Constructor method for WebSiteleriResponse.
     *
     * @uses WebSiteleriResponse::setID()
     * @uses WebSiteleriResponse::setFakulteAdi()
     * @uses WebSiteleriResponse::setFakulteID()
     * @uses WebSiteleriResponse::setTip()
     * @uses WebSiteleriResponse::setTotalPages()
     * @uses WebSiteleriResponse::setTotalRecords()
     * @uses WebSiteleriResponse::setUrl()
     * @uses WebSiteleriResponse::setUstBirimID()
     * @uses WebSiteleriResponse::setUstFakulteID()
     * @uses WebSiteleriResponse::setUstUrl()
     *
     * @param int    $iD
     * @param string $fakulteAdi
     * @param int    $fakulteID
     * @param string $tip
     * @param float  $totalPages
     * @param int    $totalRecords
     * @param string $url
     * @param int    $ustBirimID
     * @param int    $ustFakulteID
     * @param string $ustUrl
     */
    public function __construct($iD = null, $fakulteAdi = null, $fakulteID = null, $tip = null, $totalPages = null, $totalRecords = null, $url = null, $ustBirimID = null, $ustFakulteID = null, $ustUrl = null)
    {
        $this
            ->setID($iD)
            ->setFakulteAdi($fakulteAdi)
            ->setFakulteID($fakulteID)
            ->setTip($tip)
            ->setTotalPages($totalPages)
            ->setTotalRecords($totalRecords)
            ->setUrl($url)
            ->setUstBirimID($ustBirimID)
            ->setUstFakulteID($ustFakulteID)
            ->setUstUrl($ustUrl);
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
     * @return \StructType\WebSiteleriResponse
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
     * @return \StructType\WebSiteleriResponse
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
     * @return \StructType\WebSiteleriResponse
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
     * Get tip value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTip()
    {
        return isset($this->tip) ? $this->tip : null;
    }

    /**
     * Set tip value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tip
     *
     * @return \StructType\WebSiteleriResponse
     */
    public function setTip($tip = null)
    {
        // validation for constraint: string
        if (!is_null($tip) && !is_string($tip)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tip)), __LINE__);
        }
        if (is_null($tip) || (is_array($tip) && empty($tip))) {
            unset($this->tip);
        } else {
            $this->tip = $tip;
        }

        return $this;
    }

    /**
     * Get totalPages value.
     *
     * @return float|null
     */
    public function getTotalPages()
    {
        return $this->totalPages;
    }

    /**
     * Set totalPages value.
     *
     * @param float $totalPages
     *
     * @return \StructType\WebSiteleriResponse
     */
    public function setTotalPages($totalPages = null)
    {
        $this->totalPages = $totalPages;

        return $this;
    }

    /**
     * Get totalRecords value.
     *
     * @return int|null
     */
    public function getTotalRecords()
    {
        return $this->totalRecords;
    }

    /**
     * Set totalRecords value.
     *
     * @param int $totalRecords
     *
     * @return \StructType\WebSiteleriResponse
     */
    public function setTotalRecords($totalRecords = null)
    {
        // validation for constraint: int
        if (!is_null($totalRecords) && !is_numeric($totalRecords)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($totalRecords)), __LINE__);
        }
        $this->totalRecords = $totalRecords;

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
     * @return \StructType\WebSiteleriResponse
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
     * Get ustBirimID value.
     *
     * @return int|null
     */
    public function getUstBirimID()
    {
        return $this->ustBirimID;
    }

    /**
     * Set ustBirimID value.
     *
     * @param int $ustBirimID
     *
     * @return \StructType\WebSiteleriResponse
     */
    public function setUstBirimID($ustBirimID = null)
    {
        // validation for constraint: int
        if (!is_null($ustBirimID) && !is_numeric($ustBirimID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ustBirimID)), __LINE__);
        }
        $this->ustBirimID = $ustBirimID;

        return $this;
    }

    /**
     * Get ustFakulteID value.
     *
     * @return int|null
     */
    public function getUstFakulteID()
    {
        return $this->ustFakulteID;
    }

    /**
     * Set ustFakulteID value.
     *
     * @param int $ustFakulteID
     *
     * @return \StructType\WebSiteleriResponse
     */
    public function setUstFakulteID($ustFakulteID = null)
    {
        // validation for constraint: int
        if (!is_null($ustFakulteID) && !is_numeric($ustFakulteID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ustFakulteID)), __LINE__);
        }
        $this->ustFakulteID = $ustFakulteID;

        return $this;
    }

    /**
     * Get ustUrl value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getUstUrl()
    {
        return isset($this->ustUrl) ? $this->ustUrl : null;
    }

    /**
     * Set ustUrl value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ustUrl
     *
     * @return \StructType\WebSiteleriResponse
     */
    public function setUstUrl($ustUrl = null)
    {
        // validation for constraint: string
        if (!is_null($ustUrl) && !is_string($ustUrl)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ustUrl)), __LINE__);
        }
        if (is_null($ustUrl) || (is_array($ustUrl) && empty($ustUrl))) {
            unset($this->ustUrl);
        } else {
            $this->ustUrl = $ustUrl;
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
     * @return \StructType\WebSiteleriResponse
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
