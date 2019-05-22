<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for PasswordRecoveryResponse StructType.
 */
class PasswordRecoveryResponse extends AbstractStructBase
{
    /**
     * The PasswordRecoveryResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\NotificationResponse
     */
    public $PasswordRecoveryResult;

    /**
     * Constructor method for PasswordRecoveryResponse.
     *
     * @uses PasswordRecoveryResponse::setPasswordRecoveryResult()
     *
     * @param \StructType\NotificationResponse $passwordRecoveryResult
     */
    public function __construct(\StructType\NotificationResponse $passwordRecoveryResult = null)
    {
        $this
            ->setPasswordRecoveryResult($passwordRecoveryResult);
    }

    /**
     * Get PasswordRecoveryResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\NotificationResponse|null
     */
    public function getPasswordRecoveryResult()
    {
        return isset($this->PasswordRecoveryResult) ? $this->PasswordRecoveryResult : null;
    }

    /**
     * Set PasswordRecoveryResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\NotificationResponse $passwordRecoveryResult
     *
     * @return \StructType\PasswordRecoveryResponse
     */
    public function setPasswordRecoveryResult(\StructType\NotificationResponse $passwordRecoveryResult = null)
    {
        if (is_null($passwordRecoveryResult) || (is_array($passwordRecoveryResult) && empty($passwordRecoveryResult))) {
            unset($this->PasswordRecoveryResult);
        } else {
            $this->PasswordRecoveryResult = $passwordRecoveryResult;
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
     * @return \StructType\PasswordRecoveryResponse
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
