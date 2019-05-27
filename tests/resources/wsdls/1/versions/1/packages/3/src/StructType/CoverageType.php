<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for coverageType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CoverageType extends AbstractStructBase
{
    /**
     * The temporal
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Temporal
     */
    public $temporal;
    /**
     * The spatial
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Spatial
     */
    public $spatial;

    /**
     * Constructor method for coverageType.
     *
     * @uses CoverageType::setTemporal()
     * @uses CoverageType::setSpatial()
     *
     * @param \Capture\StructType\Temporal $temporal
     * @param \Capture\StructType\Spatial  $spatial
     */
    public function __construct(\Capture\StructType\Temporal $temporal = null, \Capture\StructType\Spatial $spatial = null)
    {
        $this
            ->setTemporal($temporal)
            ->setSpatial($spatial);
    }

    /**
     * Get temporal value.
     *
     * @return \Capture\StructType\Temporal|null
     */
    public function getTemporal()
    {
        return $this->temporal;
    }

    /**
     * Set temporal value.
     *
     * @param \Capture\StructType\Temporal $temporal
     *
     * @return \Capture\StructType\CoverageType
     */
    public function setTemporal(\Capture\StructType\Temporal $temporal = null)
    {
        $this->temporal = $temporal;

        return $this;
    }

    /**
     * Get spatial value.
     *
     * @return \Capture\StructType\Spatial|null
     */
    public function getSpatial()
    {
        return $this->spatial;
    }

    /**
     * Set spatial value.
     *
     * @param \Capture\StructType\Spatial $spatial
     *
     * @return \Capture\StructType\CoverageType
     */
    public function setSpatial(\Capture\StructType\Spatial $spatial = null)
    {
        $this->spatial = $spatial;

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
     * @return \Capture\StructType\CoverageType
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
