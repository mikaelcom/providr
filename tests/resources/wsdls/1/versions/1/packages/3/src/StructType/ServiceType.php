<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ServiceType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Describes the location endpoint, provider and Service Description of the service.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ServiceType extends ResourceType
{
    /**
     * The providerName
     * Meta informations extracted from the WSDL
     * - documentation: Name for the provider of a service. | Required | Support or not | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $providerName;
    /**
     * The providerEndPoint
     * Meta informations extracted from the WSDL
     * - documentation: Provider endpoint that uniquely locates the provider servicing the job request. | Optional | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $providerEndPoint;
    /**
     * The serviceDescription
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ServiceDescription
     */
    public $serviceDescription;

    /**
     * Constructor method for ServiceType.
     *
     * @uses ServiceType::setProviderName()
     * @uses ServiceType::setProviderEndPoint()
     * @uses ServiceType::setServiceDescription()
     *
     * @param string                                 $providerName
     * @param string                                 $providerEndPoint
     * @param \Capture\StructType\ServiceDescription $serviceDescription
     */
    public function __construct($providerName = null, $providerEndPoint = null, \Capture\StructType\ServiceDescription $serviceDescription = null)
    {
        $this
            ->setProviderName($providerName)
            ->setProviderEndPoint($providerEndPoint)
            ->setServiceDescription($serviceDescription);
    }

    /**
     * Get providerName value.
     *
     * @return string|null
     */
    public function getProviderName()
    {
        return $this->providerName;
    }

    /**
     * Set providerName value.
     *
     * @param string $providerName
     *
     * @return \Capture\StructType\ServiceType
     */
    public function setProviderName($providerName = null)
    {
        // validation for constraint: string
        if (!is_null($providerName) && !is_string($providerName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($providerName)), __LINE__);
        }
        $this->providerName = $providerName;

        return $this;
    }

    /**
     * Get providerEndPoint value.
     *
     * @return string|null
     */
    public function getProviderEndPoint()
    {
        return $this->providerEndPoint;
    }

    /**
     * Set providerEndPoint value.
     *
     * @param string $providerEndPoint
     *
     * @return \Capture\StructType\ServiceType
     */
    public function setProviderEndPoint($providerEndPoint = null)
    {
        // validation for constraint: string
        if (!is_null($providerEndPoint) && !is_string($providerEndPoint)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($providerEndPoint)), __LINE__);
        }
        $this->providerEndPoint = $providerEndPoint;

        return $this;
    }

    /**
     * Get serviceDescription value.
     *
     * @return \Capture\StructType\ServiceDescription|null
     */
    public function getServiceDescription()
    {
        return $this->serviceDescription;
    }

    /**
     * Set serviceDescription value.
     *
     * @param \Capture\StructType\ServiceDescription $serviceDescription
     *
     * @return \Capture\StructType\ServiceType
     */
    public function setServiceDescription(\Capture\StructType\ServiceDescription $serviceDescription = null)
    {
        $this->serviceDescription = $serviceDescription;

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
     * @return \Capture\StructType\ServiceType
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
