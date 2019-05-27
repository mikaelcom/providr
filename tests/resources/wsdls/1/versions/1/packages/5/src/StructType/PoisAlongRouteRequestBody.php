<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for PoisAlongRouteRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:PoisAlongRouteRequestBody.
 */
class PoisAlongRouteRequestBody extends AbstractStructBase
{
    /**
     * The PoiRoute
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ExtendedRoute
     */
    public $PoiRoute;
    /**
     * The RouteLegIndex
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $RouteLegIndex;
    /**
     * The SearchType
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $SearchType;
    /**
     * The GenericPOICategories
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfPOIGenericType
     */
    public $GenericPOICategories;
    /**
     * The HoSPOICategories
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfPOIHosType
     */
    public $HoSPOICategories;
    /**
     * The SearchWindowUnits
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $SearchWindowUnits;
    /**
     * The SearchWindowStart
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var float
     */
    public $SearchWindowStart;
    /**
     * The SearchWindowEnd
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var float
     */
    public $SearchWindowEnd;
    /**
     * The AirDistanceThreshold
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var float
     */
    public $AirDistanceThreshold;

    /**
     * Constructor method for PoisAlongRouteRequestBody.
     *
     * @uses PoisAlongRouteRequestBody::setPoiRoute()
     * @uses PoisAlongRouteRequestBody::setRouteLegIndex()
     * @uses PoisAlongRouteRequestBody::setSearchType()
     * @uses PoisAlongRouteRequestBody::setGenericPOICategories()
     * @uses PoisAlongRouteRequestBody::setHoSPOICategories()
     * @uses PoisAlongRouteRequestBody::setSearchWindowUnits()
     * @uses PoisAlongRouteRequestBody::setSearchWindowStart()
     * @uses PoisAlongRouteRequestBody::setSearchWindowEnd()
     * @uses PoisAlongRouteRequestBody::setAirDistanceThreshold()
     *
     * @param \StructType\ExtendedRoute        $poiRoute
     * @param int                              $routeLegIndex
     * @param string                           $searchType
     * @param \ArrayType\ArrayOfPOIGenericType $genericPOICategories
     * @param \ArrayType\ArrayOfPOIHosType     $hoSPOICategories
     * @param string                           $searchWindowUnits
     * @param float                            $searchWindowStart
     * @param float                            $searchWindowEnd
     * @param float                            $airDistanceThreshold
     */
    public function __construct(\StructType\ExtendedRoute $poiRoute = null, $routeLegIndex = null, $searchType = null, \ArrayType\ArrayOfPOIGenericType $genericPOICategories = null, \ArrayType\ArrayOfPOIHosType $hoSPOICategories = null, $searchWindowUnits = null, $searchWindowStart = null, $searchWindowEnd = null, $airDistanceThreshold = null)
    {
        $this
            ->setPoiRoute($poiRoute)
            ->setRouteLegIndex($routeLegIndex)
            ->setSearchType($searchType)
            ->setGenericPOICategories($genericPOICategories)
            ->setHoSPOICategories($hoSPOICategories)
            ->setSearchWindowUnits($searchWindowUnits)
            ->setSearchWindowStart($searchWindowStart)
            ->setSearchWindowEnd($searchWindowEnd)
            ->setAirDistanceThreshold($airDistanceThreshold);
    }

    /**
     * Get PoiRoute value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ExtendedRoute|null
     */
    public function getPoiRoute()
    {
        return isset($this->PoiRoute) ? $this->PoiRoute : null;
    }

    /**
     * Set PoiRoute value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ExtendedRoute $poiRoute
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setPoiRoute(\StructType\ExtendedRoute $poiRoute = null)
    {
        if (is_null($poiRoute) || (is_array($poiRoute) && empty($poiRoute))) {
            unset($this->PoiRoute);
        } else {
            $this->PoiRoute = $poiRoute;
        }

        return $this;
    }

    /**
     * Get RouteLegIndex value.
     *
     * @return int|null
     */
    public function getRouteLegIndex()
    {
        return $this->RouteLegIndex;
    }

    /**
     * Set RouteLegIndex value.
     *
     * @param int $routeLegIndex
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setRouteLegIndex($routeLegIndex = null)
    {
        // validation for constraint: int
        if (!is_null($routeLegIndex) && !is_numeric($routeLegIndex)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($routeLegIndex)), __LINE__);
        }
        $this->RouteLegIndex = $routeLegIndex;

        return $this;
    }

    /**
     * Get SearchType value.
     *
     * @return string|null
     */
    public function getSearchType()
    {
        return $this->SearchType;
    }

    /**
     * Set SearchType value.
     *
     * @uses \EnumType\POISearchType::valueIsValid()
     * @uses \EnumType\POISearchType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $searchType
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setSearchType($searchType = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\POISearchType::valueIsValid($searchType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $searchType, implode(', ', \EnumType\POISearchType::getValidValues())), __LINE__);
        }
        $this->SearchType = $searchType;

        return $this;
    }

    /**
     * Get GenericPOICategories value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfPOIGenericType|null
     */
    public function getGenericPOICategories()
    {
        return isset($this->GenericPOICategories) ? $this->GenericPOICategories : null;
    }

    /**
     * Set GenericPOICategories value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfPOIGenericType $genericPOICategories
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setGenericPOICategories(\ArrayType\ArrayOfPOIGenericType $genericPOICategories = null)
    {
        if (is_null($genericPOICategories) || (is_array($genericPOICategories) && empty($genericPOICategories))) {
            unset($this->GenericPOICategories);
        } else {
            $this->GenericPOICategories = $genericPOICategories;
        }

        return $this;
    }

    /**
     * Get HoSPOICategories value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfPOIHosType|null
     */
    public function getHoSPOICategories()
    {
        return isset($this->HoSPOICategories) ? $this->HoSPOICategories : null;
    }

    /**
     * Set HoSPOICategories value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfPOIHosType $hoSPOICategories
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setHoSPOICategories(\ArrayType\ArrayOfPOIHosType $hoSPOICategories = null)
    {
        if (is_null($hoSPOICategories) || (is_array($hoSPOICategories) && empty($hoSPOICategories))) {
            unset($this->HoSPOICategories);
        } else {
            $this->HoSPOICategories = $hoSPOICategories;
        }

        return $this;
    }

    /**
     * Get SearchWindowUnits value.
     *
     * @return string|null
     */
    public function getSearchWindowUnits()
    {
        return $this->SearchWindowUnits;
    }

    /**
     * Set SearchWindowUnits value.
     *
     * @uses \EnumType\PoiSearchWindowUnits::valueIsValid()
     * @uses \EnumType\PoiSearchWindowUnits::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $searchWindowUnits
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setSearchWindowUnits($searchWindowUnits = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\PoiSearchWindowUnits::valueIsValid($searchWindowUnits)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $searchWindowUnits, implode(', ', \EnumType\PoiSearchWindowUnits::getValidValues())), __LINE__);
        }
        $this->SearchWindowUnits = $searchWindowUnits;

        return $this;
    }

    /**
     * Get SearchWindowStart value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return float|null
     */
    public function getSearchWindowStart()
    {
        return isset($this->SearchWindowStart) ? $this->SearchWindowStart : null;
    }

    /**
     * Set SearchWindowStart value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param float $searchWindowStart
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setSearchWindowStart($searchWindowStart = null)
    {
        if (is_null($searchWindowStart) || (is_array($searchWindowStart) && empty($searchWindowStart))) {
            unset($this->SearchWindowStart);
        } else {
            $this->SearchWindowStart = $searchWindowStart;
        }

        return $this;
    }

    /**
     * Get SearchWindowEnd value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return float|null
     */
    public function getSearchWindowEnd()
    {
        return isset($this->SearchWindowEnd) ? $this->SearchWindowEnd : null;
    }

    /**
     * Set SearchWindowEnd value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param float $searchWindowEnd
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setSearchWindowEnd($searchWindowEnd = null)
    {
        if (is_null($searchWindowEnd) || (is_array($searchWindowEnd) && empty($searchWindowEnd))) {
            unset($this->SearchWindowEnd);
        } else {
            $this->SearchWindowEnd = $searchWindowEnd;
        }

        return $this;
    }

    /**
     * Get AirDistanceThreshold value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return float|null
     */
    public function getAirDistanceThreshold()
    {
        return isset($this->AirDistanceThreshold) ? $this->AirDistanceThreshold : null;
    }

    /**
     * Set AirDistanceThreshold value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param float $airDistanceThreshold
     *
     * @return \StructType\PoisAlongRouteRequestBody
     */
    public function setAirDistanceThreshold($airDistanceThreshold = null)
    {
        if (is_null($airDistanceThreshold) || (is_array($airDistanceThreshold) && empty($airDistanceThreshold))) {
            unset($this->AirDistanceThreshold);
        } else {
            $this->AirDistanceThreshold = $airDistanceThreshold;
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
     * @return \StructType\PoisAlongRouteRequestBody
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
