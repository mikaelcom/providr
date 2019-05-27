<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ProfilesType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ProfilesType extends AbstractStructBase
{
    /**
     * The profile
     * Meta informations extracted from the WSDL
     * - ref: bms:profile.
     *
     * @var \Capture\StructType\ProfileType
     */
    public $profile;

    /**
     * Constructor method for ProfilesType.
     *
     * @uses ProfilesType::setProfile()
     *
     * @param \Capture\StructType\ProfileType $profile
     */
    public function __construct(\Capture\StructType\ProfileType $profile = null)
    {
        $this
            ->setProfile($profile);
    }

    /**
     * Get profile value.
     *
     * @return \Capture\StructType\ProfileType|null
     */
    public function getProfile()
    {
        return $this->profile;
    }

    /**
     * Set profile value.
     *
     * @param \Capture\StructType\ProfileType $profile
     *
     * @return \Capture\StructType\ProfilesType
     */
    public function setProfile(\Capture\StructType\ProfileType $profile = null)
    {
        $this->profile = $profile;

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
     * @return \Capture\StructType\ProfilesType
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
