<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for HaliSahaRezervasyonListesiGetirResponse StructType.
 */
class HaliSahaRezervasyonListesiGetirResponse extends AbstractStructBase
{
    /**
     * The HaliSahaRezervasyonListesiGetirResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\HaliSahaRezervasyonResponse
     */
    public $HaliSahaRezervasyonListesiGetirResult;

    /**
     * Constructor method for HaliSahaRezervasyonListesiGetirResponse.
     *
     * @uses HaliSahaRezervasyonListesiGetirResponse::setHaliSahaRezervasyonListesiGetirResult()
     *
     * @param \StructType\HaliSahaRezervasyonResponse $haliSahaRezervasyonListesiGetirResult
     */
    public function __construct(\StructType\HaliSahaRezervasyonResponse $haliSahaRezervasyonListesiGetirResult = null)
    {
        $this
            ->setHaliSahaRezervasyonListesiGetirResult($haliSahaRezervasyonListesiGetirResult);
    }

    /**
     * Get HaliSahaRezervasyonListesiGetirResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\HaliSahaRezervasyonResponse|null
     */
    public function getHaliSahaRezervasyonListesiGetirResult()
    {
        return isset($this->HaliSahaRezervasyonListesiGetirResult) ? $this->HaliSahaRezervasyonListesiGetirResult : null;
    }

    /**
     * Set HaliSahaRezervasyonListesiGetirResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\HaliSahaRezervasyonResponse $haliSahaRezervasyonListesiGetirResult
     *
     * @return \StructType\HaliSahaRezervasyonListesiGetirResponse
     */
    public function setHaliSahaRezervasyonListesiGetirResult(\StructType\HaliSahaRezervasyonResponse $haliSahaRezervasyonListesiGetirResult = null)
    {
        if (is_null($haliSahaRezervasyonListesiGetirResult) || (is_array($haliSahaRezervasyonListesiGetirResult) && empty($haliSahaRezervasyonListesiGetirResult))) {
            unset($this->HaliSahaRezervasyonListesiGetirResult);
        } else {
            $this->HaliSahaRezervasyonListesiGetirResult = $haliSahaRezervasyonListesiGetirResult;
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
     * @return \StructType\HaliSahaRezervasyonListesiGetirResponse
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
