<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetPersonelWithSayfalamaResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GetPersonelWithSayfalamaResponse.
 */
class GetPersonelWithSayfalamaResponse extends AbstractStructBase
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
     * The adSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $adSoyad;
    /**
     * The ePosta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ePosta;
    /**
     * The guid
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true
     * - pattern: [\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}
     * - type: tns:guid.
     *
     * @var string
     */
    public $guid;
    /**
     * The resim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $resim;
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
     * The GetPersonelWithSayfalamaResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGetPersonelWithSayfalamaResponse
     */
    public $GetPersonelWithSayfalamaResult;

    /**
     * Constructor method for GetPersonelWithSayfalamaResponse.
     *
     * @uses GetPersonelWithSayfalamaResponse::setID()
     * @uses GetPersonelWithSayfalamaResponse::setAdSoyad()
     * @uses GetPersonelWithSayfalamaResponse::setEPosta()
     * @uses GetPersonelWithSayfalamaResponse::setGuid()
     * @uses GetPersonelWithSayfalamaResponse::setResim()
     * @uses GetPersonelWithSayfalamaResponse::setTotalPages()
     * @uses GetPersonelWithSayfalamaResponse::setTotalRecords()
     * @uses GetPersonelWithSayfalamaResponse::setGetPersonelWithSayfalamaResult()
     *
     * @param int                                                $iD
     * @param string                                             $adSoyad
     * @param string                                             $ePosta
     * @param string                                             $guid
     * @param string                                             $resim
     * @param float                                              $totalPages
     * @param int                                                $totalRecords
     * @param \ArrayType\ArrayOfGetPersonelWithSayfalamaResponse $getPersonelWithSayfalamaResult
     */
    public function __construct($iD = null, $adSoyad = null, $ePosta = null, $guid = null, $resim = null, $totalPages = null, $totalRecords = null, \ArrayType\ArrayOfGetPersonelWithSayfalamaResponse $getPersonelWithSayfalamaResult = null)
    {
        $this
            ->setID($iD)
            ->setAdSoyad($adSoyad)
            ->setEPosta($ePosta)
            ->setGuid($guid)
            ->setResim($resim)
            ->setTotalPages($totalPages)
            ->setTotalRecords($totalRecords)
            ->setGetPersonelWithSayfalamaResult($getPersonelWithSayfalamaResult);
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
     * @return \StructType\GetPersonelWithSayfalamaResponse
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
     * Get adSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAdSoyad()
    {
        return isset($this->adSoyad) ? $this->adSoyad : null;
    }

    /**
     * Set adSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $adSoyad
     *
     * @return \StructType\GetPersonelWithSayfalamaResponse
     */
    public function setAdSoyad($adSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($adSoyad) && !is_string($adSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($adSoyad)), __LINE__);
        }
        if (is_null($adSoyad) || (is_array($adSoyad) && empty($adSoyad))) {
            unset($this->adSoyad);
        } else {
            $this->adSoyad = $adSoyad;
        }

        return $this;
    }

    /**
     * Get ePosta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEPosta()
    {
        return isset($this->ePosta) ? $this->ePosta : null;
    }

    /**
     * Set ePosta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ePosta
     *
     * @return \StructType\GetPersonelWithSayfalamaResponse
     */
    public function setEPosta($ePosta = null)
    {
        // validation for constraint: string
        if (!is_null($ePosta) && !is_string($ePosta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ePosta)), __LINE__);
        }
        if (is_null($ePosta) || (is_array($ePosta) && empty($ePosta))) {
            unset($this->ePosta);
        } else {
            $this->ePosta = $ePosta;
        }

        return $this;
    }

    /**
     * Get guid value.
     *
     * @return string|null
     */
    public function getGuid()
    {
        return $this->guid;
    }

    /**
     * Set guid value.
     *
     * @param string $guid
     *
     * @return \StructType\GetPersonelWithSayfalamaResponse
     */
    public function setGuid($guid = null)
    {
        // validation for constraint: pattern
        if (is_scalar($guid) && !preg_match('/[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}/', $guid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a scalar value that matches "[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}", "%s" given', var_export($guid, true)), __LINE__);
        }
        // validation for constraint: string
        if (!is_null($guid) && !is_string($guid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($guid)), __LINE__);
        }
        $this->guid = $guid;

        return $this;
    }

    /**
     * Get resim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getResim()
    {
        return isset($this->resim) ? $this->resim : null;
    }

    /**
     * Set resim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $resim
     *
     * @return \StructType\GetPersonelWithSayfalamaResponse
     */
    public function setResim($resim = null)
    {
        // validation for constraint: string
        if (!is_null($resim) && !is_string($resim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($resim)), __LINE__);
        }
        if (is_null($resim) || (is_array($resim) && empty($resim))) {
            unset($this->resim);
        } else {
            $this->resim = $resim;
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
     * @return \StructType\GetPersonelWithSayfalamaResponse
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
     * @return \StructType\GetPersonelWithSayfalamaResponse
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
     * Get GetPersonelWithSayfalamaResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGetPersonelWithSayfalamaResponse|null
     */
    public function getGetPersonelWithSayfalamaResult()
    {
        return isset($this->GetPersonelWithSayfalamaResult) ? $this->GetPersonelWithSayfalamaResult : null;
    }

    /**
     * Set GetPersonelWithSayfalamaResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGetPersonelWithSayfalamaResponse $getPersonelWithSayfalamaResult
     *
     * @return \StructType\GetPersonelWithSayfalamaResponse
     */
    public function setGetPersonelWithSayfalamaResult(\ArrayType\ArrayOfGetPersonelWithSayfalamaResponse $getPersonelWithSayfalamaResult = null)
    {
        if (is_null($getPersonelWithSayfalamaResult) || (is_array($getPersonelWithSayfalamaResult) && empty($getPersonelWithSayfalamaResult))) {
            unset($this->GetPersonelWithSayfalamaResult);
        } else {
            $this->GetPersonelWithSayfalamaResult = $getPersonelWithSayfalamaResult;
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
     * @return \StructType\GetPersonelWithSayfalamaResponse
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
