<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AuthMobilAppResponse StructType.
 */
class AuthMobilAppResponse extends AbstractStructBase
{
    /**
     * The AuthMobilAppResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LoginWithMailResponse
     */
    public $AuthMobilAppResult;

    /**
     * Constructor method for AuthMobilAppResponse.
     *
     * @uses AuthMobilAppResponse::setAuthMobilAppResult()
     *
     * @param \StructType\LoginWithMailResponse $authMobilAppResult
     */
    public function __construct(\StructType\LoginWithMailResponse $authMobilAppResult = null)
    {
        $this
            ->setAuthMobilAppResult($authMobilAppResult);
    }

    /**
     * Get AuthMobilAppResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LoginWithMailResponse|null
     */
    public function getAuthMobilAppResult()
    {
        return isset($this->AuthMobilAppResult) ? $this->AuthMobilAppResult : null;
    }

    /**
     * Set AuthMobilAppResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\LoginWithMailResponse $authMobilAppResult
     *
     * @return \StructType\AuthMobilAppResponse
     */
    public function setAuthMobilAppResult(\StructType\LoginWithMailResponse $authMobilAppResult = null)
    {
        if (is_null($authMobilAppResult) || (is_array($authMobilAppResult) && empty($authMobilAppResult))) {
            unset($this->AuthMobilAppResult);
        } else {
            $this->AuthMobilAppResult = $authMobilAppResult;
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
     * @return \StructType\AuthMobilAppResponse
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
