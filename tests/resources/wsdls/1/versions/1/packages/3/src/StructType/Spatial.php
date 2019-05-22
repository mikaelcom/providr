<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for spatial StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Spatial extends AbstractStructBase
{
    /**
     * The locationName.
     *
     * @var \Capture\StructType\LocationName
     */
    public $locationName;
    /**
     * The coordinates
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Coordinates
     */
    public $coordinates;

    /**
     * Constructor method for spatial.
     *
     * @uses Spatial::setLocationName()
     * @uses Spatial::setCoordinates()
     *
     * @param \Capture\StructType\LocationName $locationName
     * @param \Capture\StructType\Coordinates  $coordinates
     */
    public function __construct(\Capture\StructType\LocationName $locationName = null, \Capture\StructType\Coordinates $coordinates = null)
    {
        $this
            ->setLocationName($locationName)
            ->setCoordinates($coordinates);
    }

    /**
     * Get locationName value.
     *
     * @return \Capture\StructType\LocationName|null
     */
    public function getLocationName()
    {
        return $this->locationName;
    }

    /**
     * Set locationName value.
     *
     * @param \Capture\StructType\LocationName $locationName
     *
     * @return \Capture\StructType\Spatial
     */
    public function setLocationName(\Capture\StructType\LocationName $locationName = null)
    {
        $this->locationName = $locationName;

        return $this;
    }

    /**
     * Get coordinates value.
     *
     * @return \Capture\StructType\Coordinates|null
     */
    public function getCoordinates()
    {
        return $this->coordinates;
    }

    /**
     * Set coordinates value.
     *
     * @param \Capture\StructType\Coordinates $coordinates
     *
     * @return \Capture\StructType\Spatial
     */
    public function setCoordinates(\Capture\StructType\Coordinates $coordinates = null)
    {
        $this->coordinates = $coordinates;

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
     * @return \Capture\StructType\Spatial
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
