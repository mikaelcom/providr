<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SaveKrediKartiOdemeLogResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SaveKrediKartiOdemeLogResponse.
 */
class SaveKrediKartiOdemeLogResponse extends ResponseBase
{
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
     * The kayitBasarilimi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $kayitBasarilimi;
    /**
     * The SaveKrediKartiOdemeLogResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\SaveKrediKartiOdemeLogResponse
     */
    public $SaveKrediKartiOdemeLogResult;

    /**
     * Constructor method for SaveKrediKartiOdemeLogResponse.
     *
     * @uses SaveKrediKartiOdemeLogResponse::setHataMesaji()
     * @uses SaveKrediKartiOdemeLogResponse::setKayitBasarilimi()
     * @uses SaveKrediKartiOdemeLogResponse::setSaveKrediKartiOdemeLogResult()
     *
     * @param string                                     $hataMesaji
     * @param bool                                       $kayitBasarilimi
     * @param \StructType\SaveKrediKartiOdemeLogResponse $saveKrediKartiOdemeLogResult
     */
    public function __construct($hataMesaji = null, $kayitBasarilimi = null, \StructType\SaveKrediKartiOdemeLogResponse $saveKrediKartiOdemeLogResult = null)
    {
        $this
            ->setHataMesaji($hataMesaji)
            ->setKayitBasarilimi($kayitBasarilimi)
            ->setSaveKrediKartiOdemeLogResult($saveKrediKartiOdemeLogResult);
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
     * @return \StructType\SaveKrediKartiOdemeLogResponse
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
     * Get kayitBasarilimi value.
     *
     * @return bool|null
     */
    public function getKayitBasarilimi()
    {
        return $this->kayitBasarilimi;
    }

    /**
     * Set kayitBasarilimi value.
     *
     * @param bool $kayitBasarilimi
     *
     * @return \StructType\SaveKrediKartiOdemeLogResponse
     */
    public function setKayitBasarilimi($kayitBasarilimi = null)
    {
        $this->kayitBasarilimi = $kayitBasarilimi;

        return $this;
    }

    /**
     * Get SaveKrediKartiOdemeLogResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\SaveKrediKartiOdemeLogResponse|null
     */
    public function getSaveKrediKartiOdemeLogResult()
    {
        return isset($this->SaveKrediKartiOdemeLogResult) ? $this->SaveKrediKartiOdemeLogResult : null;
    }

    /**
     * Set SaveKrediKartiOdemeLogResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\SaveKrediKartiOdemeLogResponse $saveKrediKartiOdemeLogResult
     *
     * @return \StructType\SaveKrediKartiOdemeLogResponse
     */
    public function setSaveKrediKartiOdemeLogResult(\StructType\SaveKrediKartiOdemeLogResponse $saveKrediKartiOdemeLogResult = null)
    {
        if (is_null($saveKrediKartiOdemeLogResult) || (is_array($saveKrediKartiOdemeLogResult) && empty($saveKrediKartiOdemeLogResult))) {
            unset($this->SaveKrediKartiOdemeLogResult);
        } else {
            $this->SaveKrediKartiOdemeLogResult = $saveKrediKartiOdemeLogResult;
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
     * @return \StructType\SaveKrediKartiOdemeLogResponse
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
