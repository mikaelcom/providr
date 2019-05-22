<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for HaliSahaRezervasyonYapResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:HaliSahaRezervasyonYapResponse.
 */
class HaliSahaRezervasyonYapResponse extends AbstractStructBase
{
    /**
     * The basarili
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $basarili;
    /**
     * The hataMesaji
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $hataMesaji;
    /**
     * The rezervID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $rezervID;
    /**
     * The HaliSahaRezervasyonYapResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\HaliSahaRezervasyonYapResponse
     */
    public $HaliSahaRezervasyonYapResult;

    /**
     * Constructor method for HaliSahaRezervasyonYapResponse.
     *
     * @uses HaliSahaRezervasyonYapResponse::setBasarili()
     * @uses HaliSahaRezervasyonYapResponse::setHataMesaji()
     * @uses HaliSahaRezervasyonYapResponse::setRezervID()
     * @uses HaliSahaRezervasyonYapResponse::setHaliSahaRezervasyonYapResult()
     *
     * @param bool                                       $basarili
     * @param string                                     $hataMesaji
     * @param int                                        $rezervID
     * @param \StructType\HaliSahaRezervasyonYapResponse $haliSahaRezervasyonYapResult
     */
    public function __construct($basarili = null, $hataMesaji = null, $rezervID = null, \StructType\HaliSahaRezervasyonYapResponse $haliSahaRezervasyonYapResult = null)
    {
        $this
            ->setBasarili($basarili)
            ->setHataMesaji($hataMesaji)
            ->setRezervID($rezervID)
            ->setHaliSahaRezervasyonYapResult($haliSahaRezervasyonYapResult);
    }

    /**
     * Get basarili value.
     *
     * @return bool|null
     */
    public function getBasarili()
    {
        return $this->basarili;
    }

    /**
     * Set basarili value.
     *
     * @param bool $basarili
     *
     * @return \StructType\HaliSahaRezervasyonYapResponse
     */
    public function setBasarili($basarili = null)
    {
        $this->basarili = $basarili;

        return $this;
    }

    /**
     * Get hataMesaji value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getHataMesaji()
    {
        return isset($this->hataMesaji) ? $this->hataMesaji : null;
    }

    /**
     * Set hataMesaji value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $hataMesaji
     *
     * @return \StructType\HaliSahaRezervasyonYapResponse
     */
    public function setHataMesaji($hataMesaji = null)
    {
        // validation for constraint: string
        if (!is_null($hataMesaji) && !is_string($hataMesaji)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($hataMesaji)), __LINE__);
        }
        if (is_null($hataMesaji) || (is_array($hataMesaji) && empty($hataMesaji))) {
            unset($this->hataMesaji);
        } else {
            $this->hataMesaji = $hataMesaji;
        }

        return $this;
    }

    /**
     * Get rezervID value.
     *
     * @return int|null
     */
    public function getRezervID()
    {
        return $this->rezervID;
    }

    /**
     * Set rezervID value.
     *
     * @param int $rezervID
     *
     * @return \StructType\HaliSahaRezervasyonYapResponse
     */
    public function setRezervID($rezervID = null)
    {
        // validation for constraint: int
        if (!is_null($rezervID) && !is_numeric($rezervID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($rezervID)), __LINE__);
        }
        $this->rezervID = $rezervID;

        return $this;
    }

    /**
     * Get HaliSahaRezervasyonYapResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\HaliSahaRezervasyonYapResponse|null
     */
    public function getHaliSahaRezervasyonYapResult()
    {
        return isset($this->HaliSahaRezervasyonYapResult) ? $this->HaliSahaRezervasyonYapResult : null;
    }

    /**
     * Set HaliSahaRezervasyonYapResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\HaliSahaRezervasyonYapResponse $haliSahaRezervasyonYapResult
     *
     * @return \StructType\HaliSahaRezervasyonYapResponse
     */
    public function setHaliSahaRezervasyonYapResult(\StructType\HaliSahaRezervasyonYapResponse $haliSahaRezervasyonYapResult = null)
    {
        if (is_null($haliSahaRezervasyonYapResult) || (is_array($haliSahaRezervasyonYapResult) && empty($haliSahaRezervasyonYapResult))) {
            unset($this->HaliSahaRezervasyonYapResult);
        } else {
            $this->HaliSahaRezervasyonYapResult = $haliSahaRezervasyonYapResult;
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
     * @return \StructType\HaliSahaRezervasyonYapResponse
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
