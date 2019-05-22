<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSitesiUstUrlGetirResponse StructType.
 */
class WebSitesiUstUrlGetirResponse extends AbstractStructBase
{
    /**
     * The WebSitesiUstUrlGetirResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\WebSitesiUstUrlResponse
     */
    public $WebSitesiUstUrlGetirResult;

    /**
     * Constructor method for WebSitesiUstUrlGetirResponse.
     *
     * @uses WebSitesiUstUrlGetirResponse::setWebSitesiUstUrlGetirResult()
     *
     * @param \StructType\WebSitesiUstUrlResponse $webSitesiUstUrlGetirResult
     */
    public function __construct(\StructType\WebSitesiUstUrlResponse $webSitesiUstUrlGetirResult = null)
    {
        $this
            ->setWebSitesiUstUrlGetirResult($webSitesiUstUrlGetirResult);
    }

    /**
     * Get WebSitesiUstUrlGetirResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\WebSitesiUstUrlResponse|null
     */
    public function getWebSitesiUstUrlGetirResult()
    {
        return isset($this->WebSitesiUstUrlGetirResult) ? $this->WebSitesiUstUrlGetirResult : null;
    }

    /**
     * Set WebSitesiUstUrlGetirResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\WebSitesiUstUrlResponse $webSitesiUstUrlGetirResult
     *
     * @return \StructType\WebSitesiUstUrlGetirResponse
     */
    public function setWebSitesiUstUrlGetirResult(\StructType\WebSitesiUstUrlResponse $webSitesiUstUrlGetirResult = null)
    {
        if (is_null($webSitesiUstUrlGetirResult) || (is_array($webSitesiUstUrlGetirResult) && empty($webSitesiUstUrlGetirResult))) {
            unset($this->WebSitesiUstUrlGetirResult);
        } else {
            $this->WebSitesiUstUrlGetirResult = $webSitesiUstUrlGetirResult;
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
     * @return \StructType\WebSitesiUstUrlGetirResponse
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
