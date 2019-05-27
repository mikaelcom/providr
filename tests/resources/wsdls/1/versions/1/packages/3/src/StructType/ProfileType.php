<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ProfileType StructType
 * Meta informations extracted from the WSDL
 * - documentation: A profile used by a FIMS media service to perform a job on media content. For example, it may represent the profile of a transfer media service for transferring media content and, as such, may specify the media format to be produced
 * in output. The profile provides a mechanism to specify service-provider-specific information for each operation.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class ProfileType extends ResourceType
{
    /**
     * The service
     * Meta informations extracted from the WSDL
     * - documentation: Details of the service that has been selected to execute this profile. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ServiceType
     */
    public $service;
    /**
     * The name
     * Meta informations extracted from the WSDL
     * - documentation: Name of the profile. | Optional | Optional
     * - use: optional.
     *
     * @var string
     */
    public $name;
    /**
     * The description
     * Meta informations extracted from the WSDL
     * - documentation: Description of the profile. | Optional | Optional
     * - use: optional.
     *
     * @var string
     */
    public $description;

    /**
     * Constructor method for ProfileType.
     *
     * @uses ProfileType::setService()
     * @uses ProfileType::setName()
     * @uses ProfileType::setDescription()
     *
     * @param \Capture\StructType\ServiceType $service
     * @param string                          $name
     * @param string                          $description
     */
    public function __construct(\Capture\StructType\ServiceType $service = null, $name = null, $description = null)
    {
        $this
            ->setService($service)
            ->setName($name)
            ->setDescription($description);
    }

    /**
     * Get service value.
     *
     * @return \Capture\StructType\ServiceType|null
     */
    public function getService()
    {
        return $this->service;
    }

    /**
     * Set service value.
     *
     * @param \Capture\StructType\ServiceType $service
     *
     * @return \Capture\StructType\ProfileType
     */
    public function setService(\Capture\StructType\ServiceType $service = null)
    {
        $this->service = $service;

        return $this;
    }

    /**
     * Get name value.
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set name value.
     *
     * @param string $name
     *
     * @return \Capture\StructType\ProfileType
     */
    public function setName($name = null)
    {
        // validation for constraint: string
        if (!is_null($name) && !is_string($name)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($name)), __LINE__);
        }
        $this->name = $name;

        return $this;
    }

    /**
     * Get description value.
     *
     * @return string|null
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set description value.
     *
     * @param string $description
     *
     * @return \Capture\StructType\ProfileType
     */
    public function setDescription($description = null)
    {
        // validation for constraint: string
        if (!is_null($description) && !is_string($description)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($description)), __LINE__);
        }
        $this->description = $description;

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
     * @return \Capture\StructType\ProfileType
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
