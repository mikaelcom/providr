<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for LoginWithRbisResponse StructType.
 */
class LoginWithRbisResponse extends AbstractStructBase
{
    /**
     * The LoginWithRbisResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LoginWithMailResponse
     */
    public $LoginWithRbisResult;

    /**
     * Constructor method for LoginWithRbisResponse.
     *
     * @uses LoginWithRbisResponse::setLoginWithRbisResult()
     *
     * @param \StructType\LoginWithMailResponse $loginWithRbisResult
     */
    public function __construct(\StructType\LoginWithMailResponse $loginWithRbisResult = null)
    {
        $this
            ->setLoginWithRbisResult($loginWithRbisResult);
    }

    /**
     * Get LoginWithRbisResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LoginWithMailResponse|null
     */
    public function getLoginWithRbisResult()
    {
        return isset($this->LoginWithRbisResult) ? $this->LoginWithRbisResult : null;
    }

    /**
     * Set LoginWithRbisResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\LoginWithMailResponse $loginWithRbisResult
     *
     * @return \StructType\LoginWithRbisResponse
     */
    public function setLoginWithRbisResult(\StructType\LoginWithMailResponse $loginWithRbisResult = null)
    {
        if (is_null($loginWithRbisResult) || (is_array($loginWithRbisResult) && empty($loginWithRbisResult))) {
            unset($this->LoginWithRbisResult);
        } else {
            $this->LoginWithRbisResult = $loginWithRbisResult;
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
     * @return \StructType\LoginWithRbisResponse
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
