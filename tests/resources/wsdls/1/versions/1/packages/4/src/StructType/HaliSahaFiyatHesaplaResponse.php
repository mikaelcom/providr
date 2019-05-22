<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for HaliSahaFiyatHesaplaResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:HaliSahaFiyatHesaplaResponse.
 */
class HaliSahaFiyatHesaplaResponse extends AbstractStructBase
{
    /**
     * The fiyat
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var float
     */
    public $fiyat;
    /**
     * The isSuccess
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $isSuccess;
    /**
     * The HaliSahaFiyatHesaplaResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\HaliSahaFiyatHesaplaResponse
     */
    public $HaliSahaFiyatHesaplaResult;

    /**
     * Constructor method for HaliSahaFiyatHesaplaResponse.
     *
     * @uses HaliSahaFiyatHesaplaResponse::setFiyat()
     * @uses HaliSahaFiyatHesaplaResponse::setIsSuccess()
     * @uses HaliSahaFiyatHesaplaResponse::setHaliSahaFiyatHesaplaResult()
     *
     * @param float                                    $fiyat
     * @param bool                                     $isSuccess
     * @param \StructType\HaliSahaFiyatHesaplaResponse $haliSahaFiyatHesaplaResult
     */
    public function __construct($fiyat = null, $isSuccess = null, \StructType\HaliSahaFiyatHesaplaResponse $haliSahaFiyatHesaplaResult = null)
    {
        $this
            ->setFiyat($fiyat)
            ->setIsSuccess($isSuccess)
            ->setHaliSahaFiyatHesaplaResult($haliSahaFiyatHesaplaResult);
    }

    /**
     * Get fiyat value.
     *
     * @return float|null
     */
    public function getFiyat()
    {
        return $this->fiyat;
    }

    /**
     * Set fiyat value.
     *
     * @param float $fiyat
     *
     * @return \StructType\HaliSahaFiyatHesaplaResponse
     */
    public function setFiyat($fiyat = null)
    {
        $this->fiyat = $fiyat;

        return $this;
    }

    /**
     * Get isSuccess value.
     *
     * @return bool|null
     */
    public function getIsSuccess()
    {
        return $this->isSuccess;
    }

    /**
     * Set isSuccess value.
     *
     * @param bool $isSuccess
     *
     * @return \StructType\HaliSahaFiyatHesaplaResponse
     */
    public function setIsSuccess($isSuccess = null)
    {
        $this->isSuccess = $isSuccess;

        return $this;
    }

    /**
     * Get HaliSahaFiyatHesaplaResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\HaliSahaFiyatHesaplaResponse|null
     */
    public function getHaliSahaFiyatHesaplaResult()
    {
        return isset($this->HaliSahaFiyatHesaplaResult) ? $this->HaliSahaFiyatHesaplaResult : null;
    }

    /**
     * Set HaliSahaFiyatHesaplaResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\HaliSahaFiyatHesaplaResponse $haliSahaFiyatHesaplaResult
     *
     * @return \StructType\HaliSahaFiyatHesaplaResponse
     */
    public function setHaliSahaFiyatHesaplaResult(\StructType\HaliSahaFiyatHesaplaResponse $haliSahaFiyatHesaplaResult = null)
    {
        if (is_null($haliSahaFiyatHesaplaResult) || (is_array($haliSahaFiyatHesaplaResult) && empty($haliSahaFiyatHesaplaResult))) {
            unset($this->HaliSahaFiyatHesaplaResult);
        } else {
            $this->HaliSahaFiyatHesaplaResult = $haliSahaFiyatHesaplaResult;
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
     * @return \StructType\HaliSahaFiyatHesaplaResponse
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
