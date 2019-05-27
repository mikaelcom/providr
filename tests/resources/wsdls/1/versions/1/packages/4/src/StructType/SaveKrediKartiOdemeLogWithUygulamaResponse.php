<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SaveKrediKartiOdemeLogWithUygulamaResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SaveKrediKartiOdemeLogWithUygulamaResponse.
 */
class SaveKrediKartiOdemeLogWithUygulamaResponse extends ResponseBase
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
     * The SaveKrediKartiOdemeLogWithUygulamaResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse
     */
    public $SaveKrediKartiOdemeLogWithUygulamaResult;

    /**
     * Constructor method for SaveKrediKartiOdemeLogWithUygulamaResponse.
     *
     * @uses SaveKrediKartiOdemeLogWithUygulamaResponse::setHataMesaji()
     * @uses SaveKrediKartiOdemeLogWithUygulamaResponse::setKayitBasarilimi()
     * @uses SaveKrediKartiOdemeLogWithUygulamaResponse::setSaveKrediKartiOdemeLogWithUygulamaResult()
     *
     * @param string                                                 $hataMesaji
     * @param bool                                                   $kayitBasarilimi
     * @param \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse $saveKrediKartiOdemeLogWithUygulamaResult
     */
    public function __construct($hataMesaji = null, $kayitBasarilimi = null, \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse $saveKrediKartiOdemeLogWithUygulamaResult = null)
    {
        $this
            ->setHataMesaji($hataMesaji)
            ->setKayitBasarilimi($kayitBasarilimi)
            ->setSaveKrediKartiOdemeLogWithUygulamaResult($saveKrediKartiOdemeLogWithUygulamaResult);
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
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse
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
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse
     */
    public function setKayitBasarilimi($kayitBasarilimi = null)
    {
        $this->kayitBasarilimi = $kayitBasarilimi;

        return $this;
    }

    /**
     * Get SaveKrediKartiOdemeLogWithUygulamaResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse|null
     */
    public function getSaveKrediKartiOdemeLogWithUygulamaResult()
    {
        return isset($this->SaveKrediKartiOdemeLogWithUygulamaResult) ? $this->SaveKrediKartiOdemeLogWithUygulamaResult : null;
    }

    /**
     * Set SaveKrediKartiOdemeLogWithUygulamaResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse $saveKrediKartiOdemeLogWithUygulamaResult
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse
     */
    public function setSaveKrediKartiOdemeLogWithUygulamaResult(\StructType\SaveKrediKartiOdemeLogWithUygulamaResponse $saveKrediKartiOdemeLogWithUygulamaResult = null)
    {
        if (is_null($saveKrediKartiOdemeLogWithUygulamaResult) || (is_array($saveKrediKartiOdemeLogWithUygulamaResult) && empty($saveKrediKartiOdemeLogWithUygulamaResult))) {
            unset($this->SaveKrediKartiOdemeLogWithUygulamaResult);
        } else {
            $this->SaveKrediKartiOdemeLogWithUygulamaResult = $saveKrediKartiOdemeLogWithUygulamaResult;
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
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse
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
