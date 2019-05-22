<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for HaliSahaListesiGetirResponse StructType.
 */
class HaliSahaListesiGetirResponse extends AbstractStructBase
{
    /**
     * The HaliSahaListesiGetirResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfHaliSahaListesiResponse
     */
    public $HaliSahaListesiGetirResult;

    /**
     * Constructor method for HaliSahaListesiGetirResponse.
     *
     * @uses HaliSahaListesiGetirResponse::setHaliSahaListesiGetirResult()
     *
     * @param \ArrayType\ArrayOfHaliSahaListesiResponse $haliSahaListesiGetirResult
     */
    public function __construct(\ArrayType\ArrayOfHaliSahaListesiResponse $haliSahaListesiGetirResult = null)
    {
        $this
            ->setHaliSahaListesiGetirResult($haliSahaListesiGetirResult);
    }

    /**
     * Get HaliSahaListesiGetirResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfHaliSahaListesiResponse|null
     */
    public function getHaliSahaListesiGetirResult()
    {
        return isset($this->HaliSahaListesiGetirResult) ? $this->HaliSahaListesiGetirResult : null;
    }

    /**
     * Set HaliSahaListesiGetirResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfHaliSahaListesiResponse $haliSahaListesiGetirResult
     *
     * @return \StructType\HaliSahaListesiGetirResponse
     */
    public function setHaliSahaListesiGetirResult(\ArrayType\ArrayOfHaliSahaListesiResponse $haliSahaListesiGetirResult = null)
    {
        if (is_null($haliSahaListesiGetirResult) || (is_array($haliSahaListesiGetirResult) && empty($haliSahaListesiGetirResult))) {
            unset($this->HaliSahaListesiGetirResult);
        } else {
            $this->HaliSahaListesiGetirResult = $haliSahaListesiGetirResult;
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
     * @return \StructType\HaliSahaListesiGetirResponse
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
