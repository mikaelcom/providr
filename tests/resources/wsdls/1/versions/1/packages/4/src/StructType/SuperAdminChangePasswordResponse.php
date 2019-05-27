<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SuperAdminChangePasswordResponse StructType.
 */
class SuperAdminChangePasswordResponse extends AbstractStructBase
{
    /**
     * The SuperAdminChangePasswordResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\NotificationResponse
     */
    public $SuperAdminChangePasswordResult;

    /**
     * Constructor method for SuperAdminChangePasswordResponse.
     *
     * @uses SuperAdminChangePasswordResponse::setSuperAdminChangePasswordResult()
     *
     * @param \StructType\NotificationResponse $superAdminChangePasswordResult
     */
    public function __construct(\StructType\NotificationResponse $superAdminChangePasswordResult = null)
    {
        $this
            ->setSuperAdminChangePasswordResult($superAdminChangePasswordResult);
    }

    /**
     * Get SuperAdminChangePasswordResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\NotificationResponse|null
     */
    public function getSuperAdminChangePasswordResult()
    {
        return isset($this->SuperAdminChangePasswordResult) ? $this->SuperAdminChangePasswordResult : null;
    }

    /**
     * Set SuperAdminChangePasswordResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\NotificationResponse $superAdminChangePasswordResult
     *
     * @return \StructType\SuperAdminChangePasswordResponse
     */
    public function setSuperAdminChangePasswordResult(\StructType\NotificationResponse $superAdminChangePasswordResult = null)
    {
        if (is_null($superAdminChangePasswordResult) || (is_array($superAdminChangePasswordResult) && empty($superAdminChangePasswordResult))) {
            unset($this->SuperAdminChangePasswordResult);
        } else {
            $this->SuperAdminChangePasswordResult = $superAdminChangePasswordResult;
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
     * @return \StructType\SuperAdminChangePasswordResponse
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
