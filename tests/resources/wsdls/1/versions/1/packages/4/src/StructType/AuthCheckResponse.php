<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AuthCheckResponse StructType.
 */
class AuthCheckResponse extends AbstractStructBase
{
    /**
     * The AuthCheckResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $AuthCheckResult;

    /**
     * Constructor method for AuthCheckResponse.
     *
     * @uses AuthCheckResponse::setAuthCheckResult()
     *
     * @param bool $authCheckResult
     */
    public function __construct($authCheckResult = null)
    {
        $this
            ->setAuthCheckResult($authCheckResult);
    }

    /**
     * Get AuthCheckResult value.
     *
     * @return bool|null
     */
    public function getAuthCheckResult()
    {
        return $this->AuthCheckResult;
    }

    /**
     * Set AuthCheckResult value.
     *
     * @param bool $authCheckResult
     *
     * @return \StructType\AuthCheckResponse
     */
    public function setAuthCheckResult($authCheckResult = null)
    {
        $this->AuthCheckResult = $authCheckResult;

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
     * @return \StructType\AuthCheckResponse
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
