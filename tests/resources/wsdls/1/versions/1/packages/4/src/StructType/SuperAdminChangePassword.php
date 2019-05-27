<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SuperAdminChangePassword StructType.
 */
class SuperAdminChangePassword extends AbstractStructBase
{
    /**
     * The user
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GoogleUserRequest
     */
    public $user;
    /**
     * The superAdminMailList
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $superAdminMailList;

    /**
     * Constructor method for SuperAdminChangePassword.
     *
     * @uses SuperAdminChangePassword::setUser()
     * @uses SuperAdminChangePassword::setSuperAdminMailList()
     *
     * @param \StructType\GoogleUserRequest $user
     * @param string                        $superAdminMailList
     */
    public function __construct(\StructType\GoogleUserRequest $user = null, $superAdminMailList = null)
    {
        $this
            ->setUser($user)
            ->setSuperAdminMailList($superAdminMailList);
    }

    /**
     * Get user value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GoogleUserRequest|null
     */
    public function getUser()
    {
        return isset($this->user) ? $this->user : null;
    }

    /**
     * Set user value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GoogleUserRequest $user
     *
     * @return \StructType\SuperAdminChangePassword
     */
    public function setUser(\StructType\GoogleUserRequest $user = null)
    {
        if (is_null($user) || (is_array($user) && empty($user))) {
            unset($this->user);
        } else {
            $this->user = $user;
        }

        return $this;
    }

    /**
     * Get superAdminMailList value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSuperAdminMailList()
    {
        return isset($this->superAdminMailList) ? $this->superAdminMailList : null;
    }

    /**
     * Set superAdminMailList value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $superAdminMailList
     *
     * @return \StructType\SuperAdminChangePassword
     */
    public function setSuperAdminMailList($superAdminMailList = null)
    {
        // validation for constraint: string
        if (!is_null($superAdminMailList) && !is_string($superAdminMailList)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($superAdminMailList)), __LINE__);
        }
        if (is_null($superAdminMailList) || (is_array($superAdminMailList) && empty($superAdminMailList))) {
            unset($this->superAdminMailList);
        } else {
            $this->superAdminMailList = $superAdminMailList;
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
     * @return \StructType\SuperAdminChangePassword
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
