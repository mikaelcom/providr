<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for QueryServiceDescriptionResponseType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Response to the Service Description query.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueryServiceDescriptionResponseType extends AbstractStructBase
{
    /**
     * The service
     * Meta informations extracted from the WSDL
     * - documentation: Service Description, embedded or by reference. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\ServiceType
     */
    public $service;

    /**
     * Constructor method for QueryServiceDescriptionResponseType.
     *
     * @uses QueryServiceDescriptionResponseType::setService()
     *
     * @param \Capture\StructType\ServiceType $service
     */
    public function __construct(\Capture\StructType\ServiceType $service = null)
    {
        $this
            ->setService($service);
    }

    /**
     * Get service value.
     *
     * @return \Capture\StructType\ServiceType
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
     * @return \Capture\StructType\QueryServiceDescriptionResponseType
     */
    public function setService(\Capture\StructType\ServiceType $service = null)
    {
        $this->service = $service;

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
     * @return \Capture\StructType\QueryServiceDescriptionResponseType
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
