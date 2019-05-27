<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KisiBilgileriGetirResponse StructType.
 */
class KisiBilgileriGetirResponse extends AbstractStructBase
{
    /**
     * The KisiBilgileriGetirResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KisiBilgisiResponse
     */
    public $KisiBilgileriGetirResult;

    /**
     * Constructor method for KisiBilgileriGetirResponse.
     *
     * @uses KisiBilgileriGetirResponse::setKisiBilgileriGetirResult()
     *
     * @param \StructType\KisiBilgisiResponse $kisiBilgileriGetirResult
     */
    public function __construct(\StructType\KisiBilgisiResponse $kisiBilgileriGetirResult = null)
    {
        $this
            ->setKisiBilgileriGetirResult($kisiBilgileriGetirResult);
    }

    /**
     * Get KisiBilgileriGetirResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KisiBilgisiResponse|null
     */
    public function getKisiBilgileriGetirResult()
    {
        return isset($this->KisiBilgileriGetirResult) ? $this->KisiBilgileriGetirResult : null;
    }

    /**
     * Set KisiBilgileriGetirResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\KisiBilgisiResponse $kisiBilgileriGetirResult
     *
     * @return \StructType\KisiBilgileriGetirResponse
     */
    public function setKisiBilgileriGetirResult(\StructType\KisiBilgisiResponse $kisiBilgileriGetirResult = null)
    {
        if (is_null($kisiBilgileriGetirResult) || (is_array($kisiBilgileriGetirResult) && empty($kisiBilgileriGetirResult))) {
            unset($this->KisiBilgileriGetirResult);
        } else {
            $this->KisiBilgileriGetirResult = $kisiBilgileriGetirResult;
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
     * @return \StructType\KisiBilgileriGetirResponse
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
