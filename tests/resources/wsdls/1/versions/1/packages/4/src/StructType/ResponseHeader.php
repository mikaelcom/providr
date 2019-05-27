<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ResponseHeader StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ResponseHeader.
 */
class ResponseHeader extends AbstractStructBase
{
    /**
     * The ErrorCode
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $ErrorCode;
    /**
     * The RequestKey
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true
     * - pattern: [\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}
     * - type: tns:guid.
     *
     * @var string
     */
    public $RequestKey;
    /**
     * The ResponseCode
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $ResponseCode;
    /**
     * The SendByServiceTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $SendByServiceTime;

    /**
     * Constructor method for ResponseHeader.
     *
     * @uses ResponseHeader::setErrorCode()
     * @uses ResponseHeader::setRequestKey()
     * @uses ResponseHeader::setResponseCode()
     * @uses ResponseHeader::setSendByServiceTime()
     *
     * @param string $errorCode
     * @param string $requestKey
     * @param string $responseCode
     * @param string $sendByServiceTime
     */
    public function __construct($errorCode = null, $requestKey = null, $responseCode = null, $sendByServiceTime = null)
    {
        $this
            ->setErrorCode($errorCode)
            ->setRequestKey($requestKey)
            ->setResponseCode($responseCode)
            ->setSendByServiceTime($sendByServiceTime);
    }

    /**
     * Get ErrorCode value.
     *
     * @return string|null
     */
    public function getErrorCode()
    {
        return $this->ErrorCode;
    }

    /**
     * Set ErrorCode value.
     *
     * @uses \EnumType\LoginResponseErrorCodes::valueIsValid()
     * @uses \EnumType\LoginResponseErrorCodes::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $errorCode
     *
     * @return \StructType\ResponseHeader
     */
    public function setErrorCode($errorCode = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\LoginResponseErrorCodes::valueIsValid($errorCode)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $errorCode, implode(', ', \EnumType\LoginResponseErrorCodes::getValidValues())), __LINE__);
        }
        $this->ErrorCode = $errorCode;

        return $this;
    }

    /**
     * Get RequestKey value.
     *
     * @return string|null
     */
    public function getRequestKey()
    {
        return $this->RequestKey;
    }

    /**
     * Set RequestKey value.
     *
     * @param string $requestKey
     *
     * @return \StructType\ResponseHeader
     */
    public function setRequestKey($requestKey = null)
    {
        // validation for constraint: pattern
        if (is_scalar($requestKey) && !preg_match('/[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}/', $requestKey)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a scalar value that matches "[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}", "%s" given', var_export($requestKey, true)), __LINE__);
        }
        // validation for constraint: string
        if (!is_null($requestKey) && !is_string($requestKey)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($requestKey)), __LINE__);
        }
        $this->RequestKey = $requestKey;

        return $this;
    }

    /**
     * Get ResponseCode value.
     *
     * @return string|null
     */
    public function getResponseCode()
    {
        return $this->ResponseCode;
    }

    /**
     * Set ResponseCode value.
     *
     * @uses \EnumType\LoginResponseCodes::valueIsValid()
     * @uses \EnumType\LoginResponseCodes::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $responseCode
     *
     * @return \StructType\ResponseHeader
     */
    public function setResponseCode($responseCode = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\LoginResponseCodes::valueIsValid($responseCode)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $responseCode, implode(', ', \EnumType\LoginResponseCodes::getValidValues())), __LINE__);
        }
        $this->ResponseCode = $responseCode;

        return $this;
    }

    /**
     * Get SendByServiceTime value.
     *
     * @return string|null
     */
    public function getSendByServiceTime()
    {
        return $this->SendByServiceTime;
    }

    /**
     * Set SendByServiceTime value.
     *
     * @param string $sendByServiceTime
     *
     * @return \StructType\ResponseHeader
     */
    public function setSendByServiceTime($sendByServiceTime = null)
    {
        // validation for constraint: string
        if (!is_null($sendByServiceTime) && !is_string($sendByServiceTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sendByServiceTime)), __LINE__);
        }
        $this->SendByServiceTime = $sendByServiceTime;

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
     * @return \StructType\ResponseHeader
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
