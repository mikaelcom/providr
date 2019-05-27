<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WebSitesiSilResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WebSitesiSilResponse.
 */
class WebSitesiSilResponse extends AbstractStructBase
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
     * The fakulteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $fakulteID;
    /**
     * The isSuccess
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $isSuccess;
    /**
     * The WebSitesiSilResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\WebSitesiSilResponse
     */
    public $WebSitesiSilResult;

    /**
     * Constructor method for WebSitesiSilResponse.
     *
     * @uses WebSitesiSilResponse::setExMessage()
     * @uses WebSitesiSilResponse::setFakulteID()
     * @uses WebSitesiSilResponse::setIsSuccess()
     * @uses WebSitesiSilResponse::setWebSitesiSilResult()
     *
     * @param string                           $exMessage
     * @param int                              $fakulteID
     * @param bool                             $isSuccess
     * @param \StructType\WebSitesiSilResponse $webSitesiSilResult
     */
    public function __construct($exMessage = null, $fakulteID = null, $isSuccess = null, \StructType\WebSitesiSilResponse $webSitesiSilResult = null)
    {
        $this
            ->setExMessage($exMessage)
            ->setFakulteID($fakulteID)
            ->setIsSuccess($isSuccess)
            ->setWebSitesiSilResult($webSitesiSilResult);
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
     * @return \StructType\WebSitesiSilResponse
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
     * Get fakulteID value.
     *
     * @return int|null
     */
    public function getFakulteID()
    {
        return $this->fakulteID;
    }

    /**
     * Set fakulteID value.
     *
     * @param int $fakulteID
     *
     * @return \StructType\WebSitesiSilResponse
     */
    public function setFakulteID($fakulteID = null)
    {
        // validation for constraint: int
        if (!is_null($fakulteID) && !is_numeric($fakulteID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($fakulteID)), __LINE__);
        }
        $this->fakulteID = $fakulteID;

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
     * @return \StructType\WebSitesiSilResponse
     */
    public function setIsSuccess($isSuccess = null)
    {
        $this->isSuccess = $isSuccess;

        return $this;
    }

    /**
     * Get WebSitesiSilResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\WebSitesiSilResponse|null
     */
    public function getWebSitesiSilResult()
    {
        return isset($this->WebSitesiSilResult) ? $this->WebSitesiSilResult : null;
    }

    /**
     * Set WebSitesiSilResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\WebSitesiSilResponse $webSitesiSilResult
     *
     * @return \StructType\WebSitesiSilResponse
     */
    public function setWebSitesiSilResult(\StructType\WebSitesiSilResponse $webSitesiSilResult = null)
    {
        if (is_null($webSitesiSilResult) || (is_array($webSitesiSilResult) && empty($webSitesiSilResult))) {
            unset($this->WebSitesiSilResult);
        } else {
            $this->WebSitesiSilResult = $webSitesiSilResult;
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
     * @return \StructType\WebSitesiSilResponse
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
