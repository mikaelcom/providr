<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TenisKortuListesiGetirResponse StructType.
 */
class TenisKortuListesiGetirResponse extends AbstractStructBase
{
    /**
     * The TenisKortuListesiGetirResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfTenisKortuListesiResponse
     */
    public $TenisKortuListesiGetirResult;

    /**
     * Constructor method for TenisKortuListesiGetirResponse.
     *
     * @uses TenisKortuListesiGetirResponse::setTenisKortuListesiGetirResult()
     *
     * @param \ArrayType\ArrayOfTenisKortuListesiResponse $tenisKortuListesiGetirResult
     */
    public function __construct(\ArrayType\ArrayOfTenisKortuListesiResponse $tenisKortuListesiGetirResult = null)
    {
        $this
            ->setTenisKortuListesiGetirResult($tenisKortuListesiGetirResult);
    }

    /**
     * Get TenisKortuListesiGetirResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfTenisKortuListesiResponse|null
     */
    public function getTenisKortuListesiGetirResult()
    {
        return isset($this->TenisKortuListesiGetirResult) ? $this->TenisKortuListesiGetirResult : null;
    }

    /**
     * Set TenisKortuListesiGetirResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfTenisKortuListesiResponse $tenisKortuListesiGetirResult
     *
     * @return \StructType\TenisKortuListesiGetirResponse
     */
    public function setTenisKortuListesiGetirResult(\ArrayType\ArrayOfTenisKortuListesiResponse $tenisKortuListesiGetirResult = null)
    {
        if (is_null($tenisKortuListesiGetirResult) || (is_array($tenisKortuListesiGetirResult) && empty($tenisKortuListesiGetirResult))) {
            unset($this->TenisKortuListesiGetirResult);
        } else {
            $this->TenisKortuListesiGetirResult = $tenisKortuListesiGetirResult;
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
     * @return \StructType\TenisKortuListesiGetirResponse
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
