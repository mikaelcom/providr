<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for LearnMailAddress StructType.
 */
class LearnMailAddress extends AbstractStructBase
{
    /**
     * The user
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LearnMailAddressRequest
     */
    public $user;

    /**
     * Constructor method for LearnMailAddress.
     *
     * @uses LearnMailAddress::setUser()
     *
     * @param \StructType\LearnMailAddressRequest $user
     */
    public function __construct(\StructType\LearnMailAddressRequest $user = null)
    {
        $this
            ->setUser($user);
    }

    /**
     * Get user value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LearnMailAddressRequest|null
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
     * @param \StructType\LearnMailAddressRequest $user
     *
     * @return \StructType\LearnMailAddress
     */
    public function setUser(\StructType\LearnMailAddressRequest $user = null)
    {
        if (is_null($user) || (is_array($user) && empty($user))) {
            unset($this->user);
        } else {
            $this->user = $user;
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
     * @return \StructType\LearnMailAddress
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
