<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetYemekListesiResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GetYemekListesiResponse.
 */
class GetYemekListesiResponse extends AbstractStructBase
{
    /**
     * The Mekan
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Mekan;
    /**
     * The Ogun
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfOgun
     */
    public $Ogun;
    /**
     * The Tarih
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Tarih;
    /**
     * The GetYemekListesiResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGetYemekListesiResponse
     */
    public $GetYemekListesiResult;

    /**
     * Constructor method for GetYemekListesiResponse.
     *
     * @uses GetYemekListesiResponse::setMekan()
     * @uses GetYemekListesiResponse::setOgun()
     * @uses GetYemekListesiResponse::setTarih()
     * @uses GetYemekListesiResponse::setGetYemekListesiResult()
     *
     * @param string                                    $mekan
     * @param \ArrayType\ArrayOfOgun                    $ogun
     * @param string                                    $tarih
     * @param \ArrayType\ArrayOfGetYemekListesiResponse $getYemekListesiResult
     */
    public function __construct($mekan = null, \ArrayType\ArrayOfOgun $ogun = null, $tarih = null, \ArrayType\ArrayOfGetYemekListesiResponse $getYemekListesiResult = null)
    {
        $this
            ->setMekan($mekan)
            ->setOgun($ogun)
            ->setTarih($tarih)
            ->setGetYemekListesiResult($getYemekListesiResult);
    }

    /**
     * Get Mekan value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMekan()
    {
        return isset($this->Mekan) ? $this->Mekan : null;
    }

    /**
     * Set Mekan value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $mekan
     *
     * @return \StructType\GetYemekListesiResponse
     */
    public function setMekan($mekan = null)
    {
        // validation for constraint: string
        if (!is_null($mekan) && !is_string($mekan)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($mekan)), __LINE__);
        }
        if (is_null($mekan) || (is_array($mekan) && empty($mekan))) {
            unset($this->Mekan);
        } else {
            $this->Mekan = $mekan;
        }

        return $this;
    }

    /**
     * Get Ogun value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfOgun|null
     */
    public function getOgun()
    {
        return isset($this->Ogun) ? $this->Ogun : null;
    }

    /**
     * Set Ogun value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfOgun $ogun
     *
     * @return \StructType\GetYemekListesiResponse
     */
    public function setOgun(\ArrayType\ArrayOfOgun $ogun = null)
    {
        if (is_null($ogun) || (is_array($ogun) && empty($ogun))) {
            unset($this->Ogun);
        } else {
            $this->Ogun = $ogun;
        }

        return $this;
    }

    /**
     * Get Tarih value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTarih()
    {
        return isset($this->Tarih) ? $this->Tarih : null;
    }

    /**
     * Set Tarih value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tarih
     *
     * @return \StructType\GetYemekListesiResponse
     */
    public function setTarih($tarih = null)
    {
        // validation for constraint: string
        if (!is_null($tarih) && !is_string($tarih)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tarih)), __LINE__);
        }
        if (is_null($tarih) || (is_array($tarih) && empty($tarih))) {
            unset($this->Tarih);
        } else {
            $this->Tarih = $tarih;
        }

        return $this;
    }

    /**
     * Get GetYemekListesiResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGetYemekListesiResponse|null
     */
    public function getGetYemekListesiResult()
    {
        return isset($this->GetYemekListesiResult) ? $this->GetYemekListesiResult : null;
    }

    /**
     * Set GetYemekListesiResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGetYemekListesiResponse $getYemekListesiResult
     *
     * @return \StructType\GetYemekListesiResponse
     */
    public function setGetYemekListesiResult(\ArrayType\ArrayOfGetYemekListesiResponse $getYemekListesiResult = null)
    {
        if (is_null($getYemekListesiResult) || (is_array($getYemekListesiResult) && empty($getYemekListesiResult))) {
            unset($this->GetYemekListesiResult);
        } else {
            $this->GetYemekListesiResult = $getYemekListesiResult;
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
     * @return \StructType\GetYemekListesiResponse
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
