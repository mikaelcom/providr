<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SetRoadSpeedsRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SetRoadSpeedsRequestBody.
 */
class SetRoadSpeedsRequestBody extends AbstractStructBase
{
    /**
     * The RoadSpeeds
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfRoadSpeed
     */
    public $RoadSpeeds;

    /**
     * Constructor method for SetRoadSpeedsRequestBody.
     *
     * @uses SetRoadSpeedsRequestBody::setRoadSpeeds()
     *
     * @param \ArrayType\ArrayOfRoadSpeed $roadSpeeds
     */
    public function __construct(\ArrayType\ArrayOfRoadSpeed $roadSpeeds = null)
    {
        $this
            ->setRoadSpeeds($roadSpeeds);
    }

    /**
     * Get RoadSpeeds value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfRoadSpeed|null
     */
    public function getRoadSpeeds()
    {
        return isset($this->RoadSpeeds) ? $this->RoadSpeeds : null;
    }

    /**
     * Set RoadSpeeds value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfRoadSpeed $roadSpeeds
     *
     * @return \StructType\SetRoadSpeedsRequestBody
     */
    public function setRoadSpeeds(\ArrayType\ArrayOfRoadSpeed $roadSpeeds = null)
    {
        if (is_null($roadSpeeds) || (is_array($roadSpeeds) && empty($roadSpeeds))) {
            unset($this->RoadSpeeds);
        } else {
            $this->RoadSpeeds = $roadSpeeds;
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
     * @return \StructType\SetRoadSpeedsRequestBody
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
