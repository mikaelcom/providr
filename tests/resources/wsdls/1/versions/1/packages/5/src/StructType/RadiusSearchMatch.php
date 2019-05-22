<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RadiusSearchMatch StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:RadiusSearchMatch.
 */
class RadiusSearchMatch extends AbstractStructBase
{
    /**
     * The DistanceFromCenter
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Distance
     */
    public $DistanceFromCenter;
    /**
     * The POICategory
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $POICategory;
    /**
     * The POILocation
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Location
     */
    public $POILocation;
    /**
     * The Info
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfKeyValuePairOfstringstring
     */
    public $Info;

    /**
     * Constructor method for RadiusSearchMatch.
     *
     * @uses RadiusSearchMatch::setDistanceFromCenter()
     * @uses RadiusSearchMatch::setPOICategory()
     * @uses RadiusSearchMatch::setPOILocation()
     * @uses RadiusSearchMatch::setInfo()
     *
     * @param \StructType\Distance                         $distanceFromCenter
     * @param string                                       $pOICategory
     * @param \StructType\Location                         $pOILocation
     * @param \ArrayType\ArrayOfKeyValuePairOfstringstring $info
     */
    public function __construct(\StructType\Distance $distanceFromCenter = null, $pOICategory = null, \StructType\Location $pOILocation = null, \ArrayType\ArrayOfKeyValuePairOfstringstring $info = null)
    {
        $this
            ->setDistanceFromCenter($distanceFromCenter)
            ->setPOICategory($pOICategory)
            ->setPOILocation($pOILocation)
            ->setInfo($info);
    }

    /**
     * Get DistanceFromCenter value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Distance|null
     */
    public function getDistanceFromCenter()
    {
        return isset($this->DistanceFromCenter) ? $this->DistanceFromCenter : null;
    }

    /**
     * Set DistanceFromCenter value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\Distance $distanceFromCenter
     *
     * @return \StructType\RadiusSearchMatch
     */
    public function setDistanceFromCenter(\StructType\Distance $distanceFromCenter = null)
    {
        if (is_null($distanceFromCenter) || (is_array($distanceFromCenter) && empty($distanceFromCenter))) {
            unset($this->DistanceFromCenter);
        } else {
            $this->DistanceFromCenter = $distanceFromCenter;
        }

        return $this;
    }

    /**
     * Get POICategory value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPOICategory()
    {
        return isset($this->POICategory) ? $this->POICategory : null;
    }

    /**
     * Set POICategory value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $pOICategory
     *
     * @return \StructType\RadiusSearchMatch
     */
    public function setPOICategory($pOICategory = null)
    {
        // validation for constraint: string
        if (!is_null($pOICategory) && !is_string($pOICategory)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($pOICategory)), __LINE__);
        }
        if (is_null($pOICategory) || (is_array($pOICategory) && empty($pOICategory))) {
            unset($this->POICategory);
        } else {
            $this->POICategory = $pOICategory;
        }

        return $this;
    }

    /**
     * Get POILocation value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Location|null
     */
    public function getPOILocation()
    {
        return isset($this->POILocation) ? $this->POILocation : null;
    }

    /**
     * Set POILocation value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\Location $pOILocation
     *
     * @return \StructType\RadiusSearchMatch
     */
    public function setPOILocation(\StructType\Location $pOILocation = null)
    {
        if (is_null($pOILocation) || (is_array($pOILocation) && empty($pOILocation))) {
            unset($this->POILocation);
        } else {
            $this->POILocation = $pOILocation;
        }

        return $this;
    }

    /**
     * Get Info value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfKeyValuePairOfstringstring|null
     */
    public function getInfo()
    {
        return isset($this->Info) ? $this->Info : null;
    }

    /**
     * Set Info value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfKeyValuePairOfstringstring $info
     *
     * @return \StructType\RadiusSearchMatch
     */
    public function setInfo(\ArrayType\ArrayOfKeyValuePairOfstringstring $info = null)
    {
        if (is_null($info) || (is_array($info) && empty($info))) {
            unset($this->Info);
        } else {
            $this->Info = $info;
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
     * @return \StructType\RadiusSearchMatch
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
