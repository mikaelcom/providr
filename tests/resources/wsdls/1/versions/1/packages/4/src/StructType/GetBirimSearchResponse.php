<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetBirimSearchResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GetBirimSearchResponse.
 */
class GetBirimSearchResponse extends ResponseBase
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
     * The birimAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $birimAdi;
    /**
     * The birimTipID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $birimTipID;
    /**
     * The ustBirimID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $ustBirimID;
    /**
     * The GetBirimSearchResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGetBirimSearchResponse
     */
    public $GetBirimSearchResult;

    /**
     * Constructor method for GetBirimSearchResponse.
     *
     * @uses GetBirimSearchResponse::setID()
     * @uses GetBirimSearchResponse::setBirimAdi()
     * @uses GetBirimSearchResponse::setBirimTipID()
     * @uses GetBirimSearchResponse::setUstBirimID()
     * @uses GetBirimSearchResponse::setGetBirimSearchResult()
     *
     * @param int                                      $iD
     * @param string                                   $birimAdi
     * @param int                                      $birimTipID
     * @param int                                      $ustBirimID
     * @param \ArrayType\ArrayOfGetBirimSearchResponse $getBirimSearchResult
     */
    public function __construct($iD = null, $birimAdi = null, $birimTipID = null, $ustBirimID = null, \ArrayType\ArrayOfGetBirimSearchResponse $getBirimSearchResult = null)
    {
        $this
            ->setID($iD)
            ->setBirimAdi($birimAdi)
            ->setBirimTipID($birimTipID)
            ->setUstBirimID($ustBirimID)
            ->setGetBirimSearchResult($getBirimSearchResult);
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
     * @return \StructType\GetBirimSearchResponse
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
     * @return \StructType\GetBirimSearchResponse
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
     * Get birimTipID value.
     *
     * @return int|null
     */
    public function getBirimTipID()
    {
        return $this->birimTipID;
    }

    /**
     * Set birimTipID value.
     *
     * @param int $birimTipID
     *
     * @return \StructType\GetBirimSearchResponse
     */
    public function setBirimTipID($birimTipID = null)
    {
        // validation for constraint: int
        if (!is_null($birimTipID) && !is_numeric($birimTipID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($birimTipID)), __LINE__);
        }
        $this->birimTipID = $birimTipID;

        return $this;
    }

    /**
     * Get ustBirimID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getUstBirimID()
    {
        return isset($this->ustBirimID) ? $this->ustBirimID : null;
    }

    /**
     * Set ustBirimID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $ustBirimID
     *
     * @return \StructType\GetBirimSearchResponse
     */
    public function setUstBirimID($ustBirimID = null)
    {
        // validation for constraint: int
        if (!is_null($ustBirimID) && !is_numeric($ustBirimID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ustBirimID)), __LINE__);
        }
        if (is_null($ustBirimID) || (is_array($ustBirimID) && empty($ustBirimID))) {
            unset($this->ustBirimID);
        } else {
            $this->ustBirimID = $ustBirimID;
        }

        return $this;
    }

    /**
     * Get GetBirimSearchResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGetBirimSearchResponse|null
     */
    public function getGetBirimSearchResult()
    {
        return isset($this->GetBirimSearchResult) ? $this->GetBirimSearchResult : null;
    }

    /**
     * Set GetBirimSearchResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGetBirimSearchResponse $getBirimSearchResult
     *
     * @return \StructType\GetBirimSearchResponse
     */
    public function setGetBirimSearchResult(\ArrayType\ArrayOfGetBirimSearchResponse $getBirimSearchResult = null)
    {
        if (is_null($getBirimSearchResult) || (is_array($getBirimSearchResult) && empty($getBirimSearchResult))) {
            unset($this->GetBirimSearchResult);
        } else {
            $this->GetBirimSearchResult = $getBirimSearchResult;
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
     * @return \StructType\GetBirimSearchResponse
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
