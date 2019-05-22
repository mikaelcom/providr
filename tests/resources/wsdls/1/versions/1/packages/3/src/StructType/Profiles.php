<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for profiles StructType
 * Meta informations extracted from the WSDL
 * - documentation: Capture profiles associated with this job. | Mandatory | Optional
 * - type: bms:ProfilesType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Profiles extends AbstractStructBase
{
    /**
     * The captureProfile
     * Meta informations extracted from the WSDL
     * - documentation: Capture profiles associated with this job. | Mandatory | Mandatory
     * - maxOccurs: unbounded
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\CaptureProfileType[]
     */
    public $captureProfile;

    /**
     * Constructor method for profiles.
     *
     * @uses Profiles::setCaptureProfile()
     *
     * @param \Capture\StructType\CaptureProfileType[] $captureProfile
     */
    public function __construct(array $captureProfile = [])
    {
        $this
            ->setCaptureProfile($captureProfile);
    }

    /**
     * Get captureProfile value.
     *
     * @return \Capture\StructType\CaptureProfileType[]
     */
    public function getCaptureProfile()
    {
        return $this->captureProfile;
    }

    /**
     * Set captureProfile value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\CaptureProfileType[] $captureProfile
     *
     * @return \Capture\StructType\Profiles
     */
    public function setCaptureProfile(array $captureProfile = [])
    {
        foreach ($captureProfile as $profilesCaptureProfileItem) {
            // validation for constraint: itemType
            if (!$profilesCaptureProfileItem instanceof \Capture\StructType\CaptureProfileType) {
                throw new \InvalidArgumentException(sprintf('The captureProfile property can only contain items of \Capture\StructType\CaptureProfileType, "%s" given', is_object($profilesCaptureProfileItem) ? get_class($profilesCaptureProfileItem) : gettype($profilesCaptureProfileItem)), __LINE__);
            }
        }
        $this->captureProfile = $captureProfile;

        return $this;
    }

    /**
     * Add item to captureProfile value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\CaptureProfileType $item
     *
     * @return \Capture\StructType\Profiles
     */
    public function addToCaptureProfile(\Capture\StructType\CaptureProfileType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\CaptureProfileType) {
            throw new \InvalidArgumentException(sprintf('The captureProfile property can only contain items of \Capture\StructType\CaptureProfileType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->captureProfile[] = $item;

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
     * @return \Capture\StructType\Profiles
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
