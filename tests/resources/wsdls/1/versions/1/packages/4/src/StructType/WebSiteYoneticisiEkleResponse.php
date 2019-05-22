<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteYoneticisiEkleResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WebSiteYoneticisiEkleResponse.
 */
class WebSiteYoneticisiEkleResponse extends AbstractStructBase
{
    /**
     * The exMessage
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $exMessage;
    /**
     * The isSuccess
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $isSuccess;
    /**
     * The WebSiteYoneticisiEkleResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\WebSiteYoneticisiEkleResponse
     */
    public $WebSiteYoneticisiEkleResult;

    /**
     * Constructor method for WebSiteYoneticisiEkleResponse.
     *
     * @uses WebSiteYoneticisiEkleResponse::setExMessage()
     * @uses WebSiteYoneticisiEkleResponse::setIsSuccess()
     * @uses WebSiteYoneticisiEkleResponse::setWebSiteYoneticisiEkleResult()
     *
     * @param string                                    $exMessage
     * @param bool                                      $isSuccess
     * @param \StructType\WebSiteYoneticisiEkleResponse $webSiteYoneticisiEkleResult
     */
    public function __construct($exMessage = null, $isSuccess = null, \StructType\WebSiteYoneticisiEkleResponse $webSiteYoneticisiEkleResult = null)
    {
        $this
            ->setExMessage($exMessage)
            ->setIsSuccess($isSuccess)
            ->setWebSiteYoneticisiEkleResult($webSiteYoneticisiEkleResult);
    }

    /**
     * Get exMessage value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getExMessage()
    {
        return isset($this->exMessage) ? $this->exMessage : null;
    }

    /**
     * Set exMessage value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $exMessage
     *
     * @return \StructType\WebSiteYoneticisiEkleResponse
     */
    public function setExMessage($exMessage = null)
    {
        // validation for constraint: string
        if (!is_null($exMessage) && !is_string($exMessage)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($exMessage)), __LINE__);
        }
        if (is_null($exMessage) || (is_array($exMessage) && empty($exMessage))) {
            unset($this->exMessage);
        } else {
            $this->exMessage = $exMessage;
        }

        return $this;
    }

    /**
     * Get isSuccess value.
     *
     * @return bool|null
     */
    public function getIsSuccess()
    {
        return $this->isSuccess;
    }

    /**
     * Set isSuccess value.
     *
     * @param bool $isSuccess
     *
     * @return \StructType\WebSiteYoneticisiEkleResponse
     */
    public function setIsSuccess($isSuccess = null)
    {
        $this->isSuccess = $isSuccess;

        return $this;
    }

    /**
     * Get WebSiteYoneticisiEkleResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\WebSiteYoneticisiEkleResponse|null
     */
    public function getWebSiteYoneticisiEkleResult()
    {
        return isset($this->WebSiteYoneticisiEkleResult) ? $this->WebSiteYoneticisiEkleResult : null;
    }

    /**
     * Set WebSiteYoneticisiEkleResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\WebSiteYoneticisiEkleResponse $webSiteYoneticisiEkleResult
     *
     * @return \StructType\WebSiteYoneticisiEkleResponse
     */
    public function setWebSiteYoneticisiEkleResult(\StructType\WebSiteYoneticisiEkleResponse $webSiteYoneticisiEkleResult = null)
    {
        if (is_null($webSiteYoneticisiEkleResult) || (is_array($webSiteYoneticisiEkleResult) && empty($webSiteYoneticisiEkleResult))) {
            unset($this->WebSiteYoneticisiEkleResult);
        } else {
            $this->WebSiteYoneticisiEkleResult = $webSiteYoneticisiEkleResult;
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
     * @return \StructType\WebSiteYoneticisiEkleResponse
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
