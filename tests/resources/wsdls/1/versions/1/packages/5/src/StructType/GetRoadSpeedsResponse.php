<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetRoadSpeedsResponse StructType.
 */
class GetRoadSpeedsResponse extends AbstractStructBase
{
    /**
     * The GetRoadSpeedsResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RoadSpeedsResponse
     */
    public $GetRoadSpeedsResult;

    /**
     * Constructor method for GetRoadSpeedsResponse.
     *
     * @uses GetRoadSpeedsResponse::setGetRoadSpeedsResult()
     *
     * @param \StructType\RoadSpeedsResponse $getRoadSpeedsResult
     */
    public function __construct(\StructType\RoadSpeedsResponse $getRoadSpeedsResult = null)
    {
        $this
            ->setGetRoadSpeedsResult($getRoadSpeedsResult);
    }

    /**
     * Get GetRoadSpeedsResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RoadSpeedsResponse|null
     */
    public function getGetRoadSpeedsResult()
    {
        return isset($this->GetRoadSpeedsResult) ? $this->GetRoadSpeedsResult : null;
    }

    /**
     * Set GetRoadSpeedsResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\RoadSpeedsResponse $getRoadSpeedsResult
     *
     * @return \StructType\GetRoadSpeedsResponse
     */
    public function setGetRoadSpeedsResult(\StructType\RoadSpeedsResponse $getRoadSpeedsResult = null)
    {
        if (is_null($getRoadSpeedsResult) || (is_array($getRoadSpeedsResult) && empty($getRoadSpeedsResult))) {
            unset($this->GetRoadSpeedsResult);
        } else {
            $this->GetRoadSpeedsResult = $getRoadSpeedsResult;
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
     * @return \StructType\GetRoadSpeedsResponse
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
