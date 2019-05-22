<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteleriSorgulaWithCacheResponse StructType.
 */
class WebSiteleriSorgulaWithCacheResponse extends AbstractStructBase
{
    /**
     * The WebSiteleriSorgulaWithCacheResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfWebSiteleriResponse
     */
    public $WebSiteleriSorgulaWithCacheResult;

    /**
     * Constructor method for WebSiteleriSorgulaWithCacheResponse.
     *
     * @uses WebSiteleriSorgulaWithCacheResponse::setWebSiteleriSorgulaWithCacheResult()
     *
     * @param \ArrayType\ArrayOfWebSiteleriResponse $webSiteleriSorgulaWithCacheResult
     */
    public function __construct(\ArrayType\ArrayOfWebSiteleriResponse $webSiteleriSorgulaWithCacheResult = null)
    {
        $this
            ->setWebSiteleriSorgulaWithCacheResult($webSiteleriSorgulaWithCacheResult);
    }

    /**
     * Get WebSiteleriSorgulaWithCacheResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfWebSiteleriResponse|null
     */
    public function getWebSiteleriSorgulaWithCacheResult()
    {
        return isset($this->WebSiteleriSorgulaWithCacheResult) ? $this->WebSiteleriSorgulaWithCacheResult : null;
    }

    /**
     * Set WebSiteleriSorgulaWithCacheResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfWebSiteleriResponse $webSiteleriSorgulaWithCacheResult
     *
     * @return \StructType\WebSiteleriSorgulaWithCacheResponse
     */
    public function setWebSiteleriSorgulaWithCacheResult(\ArrayType\ArrayOfWebSiteleriResponse $webSiteleriSorgulaWithCacheResult = null)
    {
        if (is_null($webSiteleriSorgulaWithCacheResult) || (is_array($webSiteleriSorgulaWithCacheResult) && empty($webSiteleriSorgulaWithCacheResult))) {
            unset($this->WebSiteleriSorgulaWithCacheResult);
        } else {
            $this->WebSiteleriSorgulaWithCacheResult = $webSiteleriSorgulaWithCacheResult;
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
     * @return \StructType\WebSiteleriSorgulaWithCacheResponse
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
