<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KonferansRezervasyonYapResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KonferansRezervasyonYapResponse.
 */
class KonferansRezervasyonYapResponse extends AbstractStructBase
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
     * The KonferansRezervasyonYapResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KonferansRezervasyonYapResponse
     */
    public $KonferansRezervasyonYapResult;

    /**
     * Constructor method for KonferansRezervasyonYapResponse.
     *
     * @uses KonferansRezervasyonYapResponse::setBasarili()
     * @uses KonferansRezervasyonYapResponse::setHataMesaji()
     * @uses KonferansRezervasyonYapResponse::setKonferansRezervasyonYapResult()
     *
     * @param bool                                        $basarili
     * @param string                                      $hataMesaji
     * @param \StructType\KonferansRezervasyonYapResponse $konferansRezervasyonYapResult
     */
    public function __construct($basarili = null, $hataMesaji = null, \StructType\KonferansRezervasyonYapResponse $konferansRezervasyonYapResult = null)
    {
        $this
            ->setBasarili($basarili)
            ->setHataMesaji($hataMesaji)
            ->setKonferansRezervasyonYapResult($konferansRezervasyonYapResult);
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
     * @return \StructType\KonferansRezervasyonYapResponse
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
     * @return \StructType\KonferansRezervasyonYapResponse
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
     * Get KonferansRezervasyonYapResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KonferansRezervasyonYapResponse|null
     */
    public function getKonferansRezervasyonYapResult()
    {
        return isset($this->KonferansRezervasyonYapResult) ? $this->KonferansRezervasyonYapResult : null;
    }

    /**
     * Set KonferansRezervasyonYapResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\KonferansRezervasyonYapResponse $konferansRezervasyonYapResult
     *
     * @return \StructType\KonferansRezervasyonYapResponse
     */
    public function setKonferansRezervasyonYapResult(\StructType\KonferansRezervasyonYapResponse $konferansRezervasyonYapResult = null)
    {
        if (is_null($konferansRezervasyonYapResult) || (is_array($konferansRezervasyonYapResult) && empty($konferansRezervasyonYapResult))) {
            unset($this->KonferansRezervasyonYapResult);
        } else {
            $this->KonferansRezervasyonYapResult = $konferansRezervasyonYapResult;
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
     * @return \StructType\KonferansRezervasyonYapResponse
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
