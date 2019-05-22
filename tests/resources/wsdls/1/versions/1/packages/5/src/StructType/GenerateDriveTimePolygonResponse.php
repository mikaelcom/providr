<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GenerateDriveTimePolygonResponse StructType.
 */
class GenerateDriveTimePolygonResponse extends AbstractStructBase
{
    /**
     * The GenerateDriveTimePolygonResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\DriveTimePolygonResponse
     */
    public $GenerateDriveTimePolygonResult;

    /**
     * Constructor method for GenerateDriveTimePolygonResponse.
     *
     * @uses GenerateDriveTimePolygonResponse::setGenerateDriveTimePolygonResult()
     *
     * @param \StructType\DriveTimePolygonResponse $generateDriveTimePolygonResult
     */
    public function __construct(\StructType\DriveTimePolygonResponse $generateDriveTimePolygonResult = null)
    {
        $this
            ->setGenerateDriveTimePolygonResult($generateDriveTimePolygonResult);
    }

    /**
     * Get GenerateDriveTimePolygonResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\DriveTimePolygonResponse|null
     */
    public function getGenerateDriveTimePolygonResult()
    {
        return isset($this->GenerateDriveTimePolygonResult) ? $this->GenerateDriveTimePolygonResult : null;
    }

    /**
     * Set GenerateDriveTimePolygonResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\DriveTimePolygonResponse $generateDriveTimePolygonResult
     *
     * @return \StructType\GenerateDriveTimePolygonResponse
     */
    public function setGenerateDriveTimePolygonResult(\StructType\DriveTimePolygonResponse $generateDriveTimePolygonResult = null)
    {
        if (is_null($generateDriveTimePolygonResult) || (is_array($generateDriveTimePolygonResult) && empty($generateDriveTimePolygonResult))) {
            unset($this->GenerateDriveTimePolygonResult);
        } else {
            $this->GenerateDriveTimePolygonResult = $generateDriveTimePolygonResult;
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
     * @return \StructType\GenerateDriveTimePolygonResponse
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
