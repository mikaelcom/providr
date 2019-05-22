<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DriveTimePolygonResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:DriveTimePolygonResponseBody.
 */
class DriveTimePolygonResponseBody extends AbstractStructBase
{
    /**
     * The PolygonPoints
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfCoordinates
     */
    public $PolygonPoints;

    /**
     * Constructor method for DriveTimePolygonResponseBody.
     *
     * @uses DriveTimePolygonResponseBody::setPolygonPoints()
     *
     * @param \ArrayType\ArrayOfCoordinates $polygonPoints
     */
    public function __construct(\ArrayType\ArrayOfCoordinates $polygonPoints = null)
    {
        $this
            ->setPolygonPoints($polygonPoints);
    }

    /**
     * Get PolygonPoints value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfCoordinates|null
     */
    public function getPolygonPoints()
    {
        return isset($this->PolygonPoints) ? $this->PolygonPoints : null;
    }

    /**
     * Set PolygonPoints value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfCoordinates $polygonPoints
     *
     * @return \StructType\DriveTimePolygonResponseBody
     */
    public function setPolygonPoints(\ArrayType\ArrayOfCoordinates $polygonPoints = null)
    {
        if (is_null($polygonPoints) || (is_array($polygonPoints) && empty($polygonPoints))) {
            unset($this->PolygonPoints);
        } else {
            $this->PolygonPoints = $polygonPoints;
        }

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
     * @return \StructType\DriveTimePolygonResponseBody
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
