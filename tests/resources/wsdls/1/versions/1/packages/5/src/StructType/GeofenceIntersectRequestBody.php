<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GeofenceIntersectRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GeofenceIntersectRequestBody.
 */
class GeofenceIntersectRequestBody extends AbstractStructBase
{
    /**
     * The fenceNames
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfstring
     */
    public $fenceNames;
    /**
     * The intersectTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $intersectTime;
    /**
     * The setIds
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfint
     */
    public $setIds;
    /**
     * The setNames
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfstring
     */
    public $setNames;
    /**
     * The setTags
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfstring
     */
    public $setTags;

    /**
     * Constructor method for GeofenceIntersectRequestBody.
     *
     * @uses GeofenceIntersectRequestBody::setFenceNames()
     * @uses GeofenceIntersectRequestBody::setIntersectTime()
     * @uses GeofenceIntersectRequestBody::setSetIds()
     * @uses GeofenceIntersectRequestBody::setSetNames()
     * @uses GeofenceIntersectRequestBody::setSetTags()
     *
     * @param \ArrayType\ArrayOfstring $fenceNames
     * @param string                   $intersectTime
     * @param \ArrayType\ArrayOfint    $setIds
     * @param \ArrayType\ArrayOfstring $setNames
     * @param \ArrayType\ArrayOfstring $setTags
     */
    public function __construct(\ArrayType\ArrayOfstring $fenceNames = null, $intersectTime = null, \ArrayType\ArrayOfint $setIds = null, \ArrayType\ArrayOfstring $setNames = null, \ArrayType\ArrayOfstring $setTags = null)
    {
        $this
            ->setFenceNames($fenceNames)
            ->setIntersectTime($intersectTime)
            ->setSetIds($setIds)
            ->setSetNames($setNames)
            ->setSetTags($setTags);
    }

    /**
     * Get fenceNames value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfstring|null
     */
    public function getFenceNames()
    {
        return isset($this->fenceNames) ? $this->fenceNames : null;
    }

    /**
     * Set fenceNames value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfstring $fenceNames
     *
     * @return \StructType\GeofenceIntersectRequestBody
     */
    public function setFenceNames(\ArrayType\ArrayOfstring $fenceNames = null)
    {
        if (is_null($fenceNames) || (is_array($fenceNames) && empty($fenceNames))) {
            unset($this->fenceNames);
        } else {
            $this->fenceNames = $fenceNames;
        }

        return $this;
    }

    /**
     * Get intersectTime value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getIntersectTime()
    {
        return isset($this->intersectTime) ? $this->intersectTime : null;
    }

    /**
     * Set intersectTime value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $intersectTime
     *
     * @return \StructType\GeofenceIntersectRequestBody
     */
    public function setIntersectTime($intersectTime = null)
    {
        // validation for constraint: string
        if (!is_null($intersectTime) && !is_string($intersectTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($intersectTime)), __LINE__);
        }
        if (is_null($intersectTime) || (is_array($intersectTime) && empty($intersectTime))) {
            unset($this->intersectTime);
        } else {
            $this->intersectTime = $intersectTime;
        }

        return $this;
    }

    /**
     * Get setIds value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfint|null
     */
    public function getSetIds()
    {
        return isset($this->setIds) ? $this->setIds : null;
    }

    /**
     * Set setIds value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfint $setIds
     *
     * @return \StructType\GeofenceIntersectRequestBody
     */
    public function setSetIds(\ArrayType\ArrayOfint $setIds = null)
    {
        if (is_null($setIds) || (is_array($setIds) && empty($setIds))) {
            unset($this->setIds);
        } else {
            $this->setIds = $setIds;
        }

        return $this;
    }

    /**
     * Get setNames value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfstring|null
     */
    public function getSetNames()
    {
        return isset($this->setNames) ? $this->setNames : null;
    }

    /**
     * Set setNames value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfstring $setNames
     *
     * @return \StructType\GeofenceIntersectRequestBody
     */
    public function setSetNames(\ArrayType\ArrayOfstring $setNames = null)
    {
        if (is_null($setNames) || (is_array($setNames) && empty($setNames))) {
            unset($this->setNames);
        } else {
            $this->setNames = $setNames;
        }

        return $this;
    }

    /**
     * Get setTags value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfstring|null
     */
    public function getSetTags()
    {
        return isset($this->setTags) ? $this->setTags : null;
    }

    /**
     * Set setTags value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfstring $setTags
     *
     * @return \StructType\GeofenceIntersectRequestBody
     */
    public function setSetTags(\ArrayType\ArrayOfstring $setTags = null)
    {
        if (is_null($setTags) || (is_array($setTags) && empty($setTags))) {
            unset($this->setTags);
        } else {
            $this->setTags = $setTags;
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
     * @return \StructType\GeofenceIntersectRequestBody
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
