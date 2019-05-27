<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Geofence StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:Geofence.
 */
class Geofence extends AddGeofence
{
    /**
     * The Id
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $Id;

    /**
     * Constructor method for Geofence.
     *
     * @uses Geofence::setId()
     *
     * @param int $id
     */
    public function __construct($id = null)
    {
        $this
            ->setId($id);
    }

    /**
     * Get Id value.
     *
     * @return int|null
     */
    public function getId()
    {
        return $this->Id;
    }

    /**
     * Set Id value.
     *
     * @param int $id
     *
     * @return \StructType\Geofence
     */
    public function setId($id = null)
    {
        // validation for constraint: int
        if (!is_null($id) && !is_numeric($id)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($id)), __LINE__);
        }
        $this->Id = $id;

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
     * @return \StructType\Geofence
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
