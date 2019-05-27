<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KrediKartiOdemeTransactionResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KrediKartiOdemeTransactionResponse.
 */
class KrediKartiOdemeTransactionResponse extends ResponseBase
{
    /**
     * The kayitBasarilimi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $kayitBasarilimi;

    /**
     * Constructor method for KrediKartiOdemeTransactionResponse.
     *
     * @uses KrediKartiOdemeTransactionResponse::setKayitBasarilimi()
     *
     * @param bool $kayitBasarilimi
     */
    public function __construct($kayitBasarilimi = null)
    {
        $this
            ->setKayitBasarilimi($kayitBasarilimi);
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
     * @return \StructType\KrediKartiOdemeTransactionResponse
     */
    public function setKayitBasarilimi($kayitBasarilimi = null)
    {
        $this->kayitBasarilimi = $kayitBasarilimi;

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
     * @return \StructType\KrediKartiOdemeTransactionResponse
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
