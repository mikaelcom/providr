<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RequestHeader StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:RequestHeader.
 */
class RequestHeader extends AbstractStructBase
{
    /**
     * The RecievedByServiceTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $RecievedByServiceTime;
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
     * The SendByClientTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $SendByClientTime;
    /**
     * The UserGuid
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true
     * - pattern: [\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}
     * - type: tns:guid.
     *
     * @var string
     */
    public $UserGuid;

    /**
     * Constructor method for RequestHeader.
     *
     * @uses RequestHeader::setRecievedByServiceTime()
     * @uses RequestHeader::setRequestKey()
     * @uses RequestHeader::setSendByClientTime()
     * @uses RequestHeader::setUserGuid()
     *
     * @param string $recievedByServiceTime
     * @param string $requestKey
     * @param string $sendByClientTime
     * @param string $userGuid
     */
    public function __construct($recievedByServiceTime = null, $requestKey = null, $sendByClientTime = null, $userGuid = null)
    {
        $this
            ->setRecievedByServiceTime($recievedByServiceTime)
            ->setRequestKey($requestKey)
            ->setSendByClientTime($sendByClientTime)
            ->setUserGuid($userGuid);
    }

    /**
     * Get RecievedByServiceTime value.
     *
     * @return string|null
     */
    public function getRecievedByServiceTime()
    {
        return $this->RecievedByServiceTime;
    }

    /**
     * Set RecievedByServiceTime value.
     *
     * @param string $recievedByServiceTime
     *
     * @return \StructType\RequestHeader
     */
    public function setRecievedByServiceTime($recievedByServiceTime = null)
    {
        // validation for constraint: string
        if (!is_null($recievedByServiceTime) && !is_string($recievedByServiceTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($recievedByServiceTime)), __LINE__);
        }
        $this->RecievedByServiceTime = $recievedByServiceTime;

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
     * @return \StructType\RequestHeader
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
     * Get SendByClientTime value.
     *
     * @return string|null
     */
    public function getSendByClientTime()
    {
        return $this->SendByClientTime;
    }

    /**
     * Set SendByClientTime value.
     *
     * @param string $sendByClientTime
     *
     * @return \StructType\RequestHeader
     */
    public function setSendByClientTime($sendByClientTime = null)
    {
        // validation for constraint: string
        if (!is_null($sendByClientTime) && !is_string($sendByClientTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sendByClientTime)), __LINE__);
        }
        $this->SendByClientTime = $sendByClientTime;

        return $this;
    }

    /**
     * Get UserGuid value.
     *
     * @return string|null
     */
    public function getUserGuid()
    {
        return $this->UserGuid;
    }

    /**
     * Set UserGuid value.
     *
     * @param string $userGuid
     *
     * @return \StructType\RequestHeader
     */
    public function setUserGuid($userGuid = null)
    {
        // validation for constraint: pattern
        if (is_scalar($userGuid) && !preg_match('/[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}/', $userGuid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a scalar value that matches "[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}", "%s" given', var_export($userGuid, true)), __LINE__);
        }
        // validation for constraint: string
        if (!is_null($userGuid) && !is_string($userGuid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($userGuid)), __LINE__);
        }
        $this->UserGuid = $userGuid;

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
     * @return \StructType\RequestHeader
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
