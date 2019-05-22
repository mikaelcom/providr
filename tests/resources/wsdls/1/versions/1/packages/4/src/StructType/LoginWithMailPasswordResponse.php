<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for LoginWithMailPasswordResponse StructType.
 */
class LoginWithMailPasswordResponse extends AbstractStructBase
{
    /**
     * The LoginWithMailPasswordResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LoginWithMailResponse
     */
    public $LoginWithMailPasswordResult;

    /**
     * Constructor method for LoginWithMailPasswordResponse.
     *
     * @uses LoginWithMailPasswordResponse::setLoginWithMailPasswordResult()
     *
     * @param \StructType\LoginWithMailResponse $loginWithMailPasswordResult
     */
    public function __construct(\StructType\LoginWithMailResponse $loginWithMailPasswordResult = null)
    {
        $this
            ->setLoginWithMailPasswordResult($loginWithMailPasswordResult);
    }

    /**
     * Get LoginWithMailPasswordResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LoginWithMailResponse|null
     */
    public function getLoginWithMailPasswordResult()
    {
        return isset($this->LoginWithMailPasswordResult) ? $this->LoginWithMailPasswordResult : null;
    }

    /**
     * Set LoginWithMailPasswordResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\LoginWithMailResponse $loginWithMailPasswordResult
     *
     * @return \StructType\LoginWithMailPasswordResponse
     */
    public function setLoginWithMailPasswordResult(\StructType\LoginWithMailResponse $loginWithMailPasswordResult = null)
    {
        if (is_null($loginWithMailPasswordResult) || (is_array($loginWithMailPasswordResult) && empty($loginWithMailPasswordResult))) {
            unset($this->LoginWithMailPasswordResult);
        } else {
            $this->LoginWithMailPasswordResult = $loginWithMailPasswordResult;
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
     * @return \StructType\LoginWithMailPasswordResponse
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
