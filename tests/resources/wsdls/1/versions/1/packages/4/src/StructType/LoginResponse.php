<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for LoginResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:LoginResponse.
 */
class LoginResponse extends ResponseBase
{
    /**
     * The Name
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Name;
    /**
     * The Request
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LoginRequest
     */
    public $Request;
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
     * The LoginResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LoginResponse
     */
    public $LoginResult;

    /**
     * Constructor method for LoginResponse.
     *
     * @uses LoginResponse::setName()
     * @uses LoginResponse::setRequest()
     * @uses LoginResponse::setUserGuid()
     * @uses LoginResponse::setLoginResult()
     *
     * @param string                    $name
     * @param \StructType\LoginRequest  $request
     * @param string                    $userGuid
     * @param \StructType\LoginResponse $loginResult
     */
    public function __construct($name = null, \StructType\LoginRequest $request = null, $userGuid = null, \StructType\LoginResponse $loginResult = null)
    {
        $this
            ->setName($name)
            ->setRequest($request)
            ->setUserGuid($userGuid)
            ->setLoginResult($loginResult);
    }

    /**
     * Get Name value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getName()
    {
        return isset($this->Name) ? $this->Name : null;
    }

    /**
     * Set Name value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $name
     *
     * @return \StructType\LoginResponse
     */
    public function setName($name = null)
    {
        // validation for constraint: string
        if (!is_null($name) && !is_string($name)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($name)), __LINE__);
        }
        if (is_null($name) || (is_array($name) && empty($name))) {
            unset($this->Name);
        } else {
            $this->Name = $name;
        }

        return $this;
    }

    /**
     * Get Request value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LoginRequest|null
     */
    public function getRequest()
    {
        return isset($this->Request) ? $this->Request : null;
    }

    /**
     * Set Request value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\LoginRequest $request
     *
     * @return \StructType\LoginResponse
     */
    public function setRequest(\StructType\LoginRequest $request = null)
    {
        if (is_null($request) || (is_array($request) && empty($request))) {
            unset($this->Request);
        } else {
            $this->Request = $request;
        }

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
     * @return \StructType\LoginResponse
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
     * Get LoginResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LoginResponse|null
     */
    public function getLoginResult()
    {
        return isset($this->LoginResult) ? $this->LoginResult : null;
    }

    /**
     * Set LoginResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\LoginResponse $loginResult
     *
     * @return \StructType\LoginResponse
     */
    public function setLoginResult(\StructType\LoginResponse $loginResult = null)
    {
        if (is_null($loginResult) || (is_array($loginResult) && empty($loginResult))) {
            unset($this->LoginResult);
        } else {
            $this->LoginResult = $loginResult;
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
     * @return \StructType\LoginResponse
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
