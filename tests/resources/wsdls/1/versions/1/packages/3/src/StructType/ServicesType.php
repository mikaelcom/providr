<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ServicesType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ServicesType extends AbstractStructBase
{
    /**
     * The service
     * Meta informations extracted from the WSDL
     * - ref: bms:service.
     *
     * @var \Capture\StructType\ServiceType
     */
    public $service;

    /**
     * Constructor method for ServicesType.
     *
     * @uses ServicesType::setService()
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
     * @return \Capture\StructType\ServicesType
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
     * @return \Capture\StructType\ServicesType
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
