<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSiteYoneticisiSilResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WebSiteYoneticisiSilResponse.
 */
class WebSiteYoneticisiSilResponse extends AbstractStructBase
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
     * The WebSiteYoneticisiSilResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\WebSiteYoneticisiSilResponse
     */
    public $WebSiteYoneticisiSilResult;

    /**
     * Constructor method for WebSiteYoneticisiSilResponse.
     *
     * @uses WebSiteYoneticisiSilResponse::setExMessage()
     * @uses WebSiteYoneticisiSilResponse::setIsSuccess()
     * @uses WebSiteYoneticisiSilResponse::setWebSiteYoneticisiSilResult()
     *
     * @param string                                   $exMessage
     * @param bool                                     $isSuccess
     * @param \StructType\WebSiteYoneticisiSilResponse $webSiteYoneticisiSilResult
     */
    public function __construct($exMessage = null, $isSuccess = null, \StructType\WebSiteYoneticisiSilResponse $webSiteYoneticisiSilResult = null)
    {
        $this
            ->setExMessage($exMessage)
            ->setIsSuccess($isSuccess)
            ->setWebSiteYoneticisiSilResult($webSiteYoneticisiSilResult);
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
     * @return \StructType\WebSiteYoneticisiSilResponse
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
     * @return \StructType\WebSiteYoneticisiSilResponse
     */
    public function setIsSuccess($isSuccess = null)
    {
        $this->isSuccess = $isSuccess;

        return $this;
    }

    /**
     * Get WebSiteYoneticisiSilResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\WebSiteYoneticisiSilResponse|null
     */
    public function getWebSiteYoneticisiSilResult()
    {
        return isset($this->WebSiteYoneticisiSilResult) ? $this->WebSiteYoneticisiSilResult : null;
    }

    /**
     * Set WebSiteYoneticisiSilResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\WebSiteYoneticisiSilResponse $webSiteYoneticisiSilResult
     *
     * @return \StructType\WebSiteYoneticisiSilResponse
     */
    public function setWebSiteYoneticisiSilResult(\StructType\WebSiteYoneticisiSilResponse $webSiteYoneticisiSilResult = null)
    {
        if (is_null($webSiteYoneticisiSilResult) || (is_array($webSiteYoneticisiSilResult) && empty($webSiteYoneticisiSilResult))) {
            unset($this->WebSiteYoneticisiSilResult);
        } else {
            $this->WebSiteYoneticisiSilResult = $webSiteYoneticisiSilResult;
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
     * @return \StructType\WebSiteYoneticisiSilResponse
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
