<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ResourcesType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ResourcesType extends AbstractStructBase
{
    /**
     * The resource
     * Meta informations extracted from the WSDL
     * - ref: bms:resource.
     *
     * @var \Capture\StructType\ResourceType
     */
    public $resource;

    /**
     * Constructor method for ResourcesType.
     *
     * @uses ResourcesType::setResource()
     *
     * @param \Capture\StructType\ResourceType $resource
     */
    public function __construct(\Capture\StructType\ResourceType $resource = null)
    {
        $this
            ->setResource($resource);
    }

    /**
     * Get resource value.
     *
     * @return \Capture\StructType\ResourceType|null
     */
    public function getResource()
    {
        return $this->resource;
    }

    /**
     * Set resource value.
     *
     * @param \Capture\StructType\ResourceType $resource
     *
     * @return \Capture\StructType\ResourcesType
     */
    public function setResource(\Capture\StructType\ResourceType $resource = null)
    {
        $this->resource = $resource;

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
     * @return \Capture\StructType\ResourcesType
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
