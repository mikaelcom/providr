<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GoogleLdapDeleteUser StructType.
 */
class GoogleLdapDeleteUser extends AbstractStructBase
{
    /**
     * The user
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\User
     */
    public $user;
    /**
     * The param
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GoogleUserDelAddRequest
     */
    public $param;

    /**
     * Constructor method for GoogleLdapDeleteUser.
     *
     * @uses GoogleLdapDeleteUser::setUser()
     * @uses GoogleLdapDeleteUser::setParam()
     *
     * @param \StructType\User                    $user
     * @param \StructType\GoogleUserDelAddRequest $param
     */
    public function __construct(\StructType\User $user = null, \StructType\GoogleUserDelAddRequest $param = null)
    {
        $this
            ->setUser($user)
            ->setParam($param);
    }

    /**
     * Get user value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\User|null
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
     * @param \StructType\User $user
     *
     * @return \StructType\GoogleLdapDeleteUser
     */
    public function setUser(\StructType\User $user = null)
    {
        if (is_null($user) || (is_array($user) && empty($user))) {
            unset($this->user);
        } else {
            $this->user = $user;
        }

        return $this;
    }

    /**
     * Get param value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GoogleUserDelAddRequest|null
     */
    public function getParam()
    {
        return isset($this->param) ? $this->param : null;
    }

    /**
     * Set param value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GoogleUserDelAddRequest $param
     *
     * @return \StructType\GoogleLdapDeleteUser
     */
    public function setParam(\StructType\GoogleUserDelAddRequest $param = null)
    {
        if (is_null($param) || (is_array($param) && empty($param))) {
            unset($this->param);
        } else {
            $this->param = $param;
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
     * @return \StructType\GoogleLdapDeleteUser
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
