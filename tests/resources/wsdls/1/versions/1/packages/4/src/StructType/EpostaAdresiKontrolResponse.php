<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for EpostaAdresiKontrolResponse StructType.
 */
class EpostaAdresiKontrolResponse extends AbstractStructBase
{
    /**
     * The EpostaAdresiKontrolResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KisiBilgisiResponse
     */
    public $EpostaAdresiKontrolResult;

    /**
     * Constructor method for EpostaAdresiKontrolResponse.
     *
     * @uses EpostaAdresiKontrolResponse::setEpostaAdresiKontrolResult()
     *
     * @param \StructType\KisiBilgisiResponse $epostaAdresiKontrolResult
     */
    public function __construct(\StructType\KisiBilgisiResponse $epostaAdresiKontrolResult = null)
    {
        $this
            ->setEpostaAdresiKontrolResult($epostaAdresiKontrolResult);
    }

    /**
     * Get EpostaAdresiKontrolResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KisiBilgisiResponse|null
     */
    public function getEpostaAdresiKontrolResult()
    {
        return isset($this->EpostaAdresiKontrolResult) ? $this->EpostaAdresiKontrolResult : null;
    }

    /**
     * Set EpostaAdresiKontrolResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\KisiBilgisiResponse $epostaAdresiKontrolResult
     *
     * @return \StructType\EpostaAdresiKontrolResponse
     */
    public function setEpostaAdresiKontrolResult(\StructType\KisiBilgisiResponse $epostaAdresiKontrolResult = null)
    {
        if (is_null($epostaAdresiKontrolResult) || (is_array($epostaAdresiKontrolResult) && empty($epostaAdresiKontrolResult))) {
            unset($this->EpostaAdresiKontrolResult);
        } else {
            $this->EpostaAdresiKontrolResult = $epostaAdresiKontrolResult;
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
     * @return \StructType\EpostaAdresiKontrolResponse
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
