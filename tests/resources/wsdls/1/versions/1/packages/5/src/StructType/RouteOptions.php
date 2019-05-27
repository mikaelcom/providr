<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RouteOptions StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:RouteOptions.
 */
class RouteOptions extends AbstractStructBase
{
    /**
     * The AFSetIDs
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfint
     */
    public $AFSetIDs;
    /**
     * The BordersOpen
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $BordersOpen;
    /**
     * The ClassOverrides
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $ClassOverrides;
    /**
     * The DistanceUnits
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $DistanceUnits;
    /**
     * The ElevLimit
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $ElevLimit;
    /**
     * The FerryDiscourage
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $FerryDiscourage;
    /**
     * The FuelRoute
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $FuelRoute;
    /**
     * The GovernorSpeedLimit
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $GovernorSpeedLimit;
    /**
     * The HazMatType
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $HazMatType;
    /**
     * The HighwayOnly
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $HighwayOnly;
    /**
     * The HoSOptions
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\HoursOfServiceOptions
     */
    public $HoSOptions;
    /**
     * The HubRouting
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $HubRouting;
    /**
     * The OverrideRestrict
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $OverrideRestrict;
    /**
     * The RouteOptimization
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $RouteOptimization;
    /**
     * The RoutingType
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $RoutingType;
    /**
     * The SideOfStreetAdherence
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $SideOfStreetAdherence;
    /**
     * The TollDiscourage
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $TollDiscourage;
    /**
     * The TruckCfg
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TruckConfig
     */
    public $TruckCfg;
    /**
     * The UseAvoidsAndFavors
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $UseAvoidsAndFavors;
    /**
     * The VehicleType
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $VehicleType;

    /**
     * Constructor method for RouteOptions.
     *
     * @uses RouteOptions::setAFSetIDs()
     * @uses RouteOptions::setBordersOpen()
     * @uses RouteOptions::setClassOverrides()
     * @uses RouteOptions::setDistanceUnits()
     * @uses RouteOptions::setElevLimit()
     * @uses RouteOptions::setFerryDiscourage()
     * @uses RouteOptions::setFuelRoute()
     * @uses RouteOptions::setGovernorSpeedLimit()
     * @uses RouteOptions::setHazMatType()
     * @uses RouteOptions::setHighwayOnly()
     * @uses RouteOptions::setHoSOptions()
     * @uses RouteOptions::setHubRouting()
     * @uses RouteOptions::setOverrideRestrict()
     * @uses RouteOptions::setRouteOptimization()
     * @uses RouteOptions::setRoutingType()
     * @uses RouteOptions::setSideOfStreetAdherence()
     * @uses RouteOptions::setTollDiscourage()
     * @uses RouteOptions::setTruckCfg()
     * @uses RouteOptions::setUseAvoidsAndFavors()
     * @uses RouteOptions::setVehicleType()
     *
     * @param \ArrayType\ArrayOfint             $aFSetIDs
     * @param bool                              $bordersOpen
     * @param string                            $classOverrides
     * @param string                            $distanceUnits
     * @param int                               $elevLimit
     * @param bool                              $ferryDiscourage
     * @param bool                              $fuelRoute
     * @param int                               $governorSpeedLimit
     * @param string                            $hazMatType
     * @param bool                              $highwayOnly
     * @param \StructType\HoursOfServiceOptions $hoSOptions
     * @param bool                              $hubRouting
     * @param bool                              $overrideRestrict
     * @param string                            $routeOptimization
     * @param string                            $routingType
     * @param string                            $sideOfStreetAdherence
     * @param bool                              $tollDiscourage
     * @param \StructType\TruckConfig           $truckCfg
     * @param bool                              $useAvoidsAndFavors
     * @param string                            $vehicleType
     */
    public function __construct(\ArrayType\ArrayOfint $aFSetIDs = null, $bordersOpen = null, $classOverrides = null, $distanceUnits = null, $elevLimit = null, $ferryDiscourage = null, $fuelRoute = null, $governorSpeedLimit = null, $hazMatType = null, $highwayOnly = null, \StructType\HoursOfServiceOptions $hoSOptions = null, $hubRouting = null, $overrideRestrict = null, $routeOptimization = null, $routingType = null, $sideOfStreetAdherence = null, $tollDiscourage = null, \StructType\TruckConfig $truckCfg = null, $useAvoidsAndFavors = null, $vehicleType = null)
    {
        $this
            ->setAFSetIDs($aFSetIDs)
            ->setBordersOpen($bordersOpen)
            ->setClassOverrides($classOverrides)
            ->setDistanceUnits($distanceUnits)
            ->setElevLimit($elevLimit)
            ->setFerryDiscourage($ferryDiscourage)
            ->setFuelRoute($fuelRoute)
            ->setGovernorSpeedLimit($governorSpeedLimit)
            ->setHazMatType($hazMatType)
            ->setHighwayOnly($highwayOnly)
            ->setHoSOptions($hoSOptions)
            ->setHubRouting($hubRouting)
            ->setOverrideRestrict($overrideRestrict)
            ->setRouteOptimization($routeOptimization)
            ->setRoutingType($routingType)
            ->setSideOfStreetAdherence($sideOfStreetAdherence)
            ->setTollDiscourage($tollDiscourage)
            ->setTruckCfg($truckCfg)
            ->setUseAvoidsAndFavors($useAvoidsAndFavors)
            ->setVehicleType($vehicleType);
    }

    /**
     * Get AFSetIDs value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfint|null
     */
    public function getAFSetIDs()
    {
        return isset($this->AFSetIDs) ? $this->AFSetIDs : null;
    }

    /**
     * Set AFSetIDs value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfint $aFSetIDs
     *
     * @return \StructType\RouteOptions
     */
    public function setAFSetIDs(\ArrayType\ArrayOfint $aFSetIDs = null)
    {
        if (is_null($aFSetIDs) || (is_array($aFSetIDs) && empty($aFSetIDs))) {
            unset($this->AFSetIDs);
        } else {
            $this->AFSetIDs = $aFSetIDs;
        }

        return $this;
    }

    /**
     * Get BordersOpen value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getBordersOpen()
    {
        return isset($this->BordersOpen) ? $this->BordersOpen : null;
    }

    /**
     * Set BordersOpen value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $bordersOpen
     *
     * @return \StructType\RouteOptions
     */
    public function setBordersOpen($bordersOpen = null)
    {
        if (is_null($bordersOpen) || (is_array($bordersOpen) && empty($bordersOpen))) {
            unset($this->BordersOpen);
        } else {
            $this->BordersOpen = $bordersOpen;
        }

        return $this;
    }

    /**
     * Get ClassOverrides value.
     *
     * @return string|null
     */
    public function getClassOverrides()
    {
        return $this->ClassOverrides;
    }

    /**
     * Set ClassOverrides value.
     *
     * @uses \EnumType\ClassOverrideType::valueIsValid()
     * @uses \EnumType\ClassOverrideType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $classOverrides
     *
     * @return \StructType\RouteOptions
     */
    public function setClassOverrides($classOverrides = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\ClassOverrideType::valueIsValid($classOverrides)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $classOverrides, implode(', ', \EnumType\ClassOverrideType::getValidValues())), __LINE__);
        }
        $this->ClassOverrides = $classOverrides;

        return $this;
    }

    /**
     * Get DistanceUnits value.
     *
     * @return string|null
     */
    public function getDistanceUnits()
    {
        return $this->DistanceUnits;
    }

    /**
     * Set DistanceUnits value.
     *
     * @uses \EnumType\DistanceUnits::valueIsValid()
     * @uses \EnumType\DistanceUnits::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $distanceUnits
     *
     * @return \StructType\RouteOptions
     */
    public function setDistanceUnits($distanceUnits = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\DistanceUnits::valueIsValid($distanceUnits)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $distanceUnits, implode(', ', \EnumType\DistanceUnits::getValidValues())), __LINE__);
        }
        $this->DistanceUnits = $distanceUnits;

        return $this;
    }

    /**
     * Get ElevLimit value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getElevLimit()
    {
        return isset($this->ElevLimit) ? $this->ElevLimit : null;
    }

    /**
     * Set ElevLimit value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $elevLimit
     *
     * @return \StructType\RouteOptions
     */
    public function setElevLimit($elevLimit = null)
    {
        // validation for constraint: int
        if (!is_null($elevLimit) && !is_numeric($elevLimit)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($elevLimit)), __LINE__);
        }
        if (is_null($elevLimit) || (is_array($elevLimit) && empty($elevLimit))) {
            unset($this->ElevLimit);
        } else {
            $this->ElevLimit = $elevLimit;
        }

        return $this;
    }

    /**
     * Get FerryDiscourage value.
     *
     * @return bool|null
     */
    public function getFerryDiscourage()
    {
        return $this->FerryDiscourage;
    }

    /**
     * Set FerryDiscourage value.
     *
     * @param bool $ferryDiscourage
     *
     * @return \StructType\RouteOptions
     */
    public function setFerryDiscourage($ferryDiscourage = null)
    {
        $this->FerryDiscourage = $ferryDiscourage;

        return $this;
    }

    /**
     * Get FuelRoute value.
     *
     * @return bool|null
     */
    public function getFuelRoute()
    {
        return $this->FuelRoute;
    }

    /**
     * Set FuelRoute value.
     *
     * @param bool $fuelRoute
     *
     * @return \StructType\RouteOptions
     */
    public function setFuelRoute($fuelRoute = null)
    {
        $this->FuelRoute = $fuelRoute;

        return $this;
    }

    /**
     * Get GovernorSpeedLimit value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getGovernorSpeedLimit()
    {
        return isset($this->GovernorSpeedLimit) ? $this->GovernorSpeedLimit : null;
    }

    /**
     * Set GovernorSpeedLimit value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $governorSpeedLimit
     *
     * @return \StructType\RouteOptions
     */
    public function setGovernorSpeedLimit($governorSpeedLimit = null)
    {
        // validation for constraint: int
        if (!is_null($governorSpeedLimit) && !is_numeric($governorSpeedLimit)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($governorSpeedLimit)), __LINE__);
        }
        if (is_null($governorSpeedLimit) || (is_array($governorSpeedLimit) && empty($governorSpeedLimit))) {
            unset($this->GovernorSpeedLimit);
        } else {
            $this->GovernorSpeedLimit = $governorSpeedLimit;
        }

        return $this;
    }

    /**
     * Get HazMatType value.
     *
     * @return string|null
     */
    public function getHazMatType()
    {
        return $this->HazMatType;
    }

    /**
     * Set HazMatType value.
     *
     * @uses \EnumType\HazMatType::valueIsValid()
     * @uses \EnumType\HazMatType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $hazMatType
     *
     * @return \StructType\RouteOptions
     */
    public function setHazMatType($hazMatType = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\HazMatType::valueIsValid($hazMatType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $hazMatType, implode(', ', \EnumType\HazMatType::getValidValues())), __LINE__);
        }
        $this->HazMatType = $hazMatType;

        return $this;
    }

    /**
     * Get HighwayOnly value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getHighwayOnly()
    {
        return isset($this->HighwayOnly) ? $this->HighwayOnly : null;
    }

    /**
     * Set HighwayOnly value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $highwayOnly
     *
     * @return \StructType\RouteOptions
     */
    public function setHighwayOnly($highwayOnly = null)
    {
        if (is_null($highwayOnly) || (is_array($highwayOnly) && empty($highwayOnly))) {
            unset($this->HighwayOnly);
        } else {
            $this->HighwayOnly = $highwayOnly;
        }

        return $this;
    }

    /**
     * Get HoSOptions value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\HoursOfServiceOptions|null
     */
    public function getHoSOptions()
    {
        return isset($this->HoSOptions) ? $this->HoSOptions : null;
    }

    /**
     * Set HoSOptions value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\HoursOfServiceOptions $hoSOptions
     *
     * @return \StructType\RouteOptions
     */
    public function setHoSOptions(\StructType\HoursOfServiceOptions $hoSOptions = null)
    {
        if (is_null($hoSOptions) || (is_array($hoSOptions) && empty($hoSOptions))) {
            unset($this->HoSOptions);
        } else {
            $this->HoSOptions = $hoSOptions;
        }

        return $this;
    }

    /**
     * Get HubRouting value.
     *
     * @return bool|null
     */
    public function getHubRouting()
    {
        return $this->HubRouting;
    }

    /**
     * Set HubRouting value.
     *
     * @param bool $hubRouting
     *
     * @return \StructType\RouteOptions
     */
    public function setHubRouting($hubRouting = null)
    {
        $this->HubRouting = $hubRouting;

        return $this;
    }

    /**
     * Get OverrideRestrict value.
     *
     * @return bool|null
     */
    public function getOverrideRestrict()
    {
        return $this->OverrideRestrict;
    }

    /**
     * Set OverrideRestrict value.
     *
     * @param bool $overrideRestrict
     *
     * @return \StructType\RouteOptions
     */
    public function setOverrideRestrict($overrideRestrict = null)
    {
        $this->OverrideRestrict = $overrideRestrict;

        return $this;
    }

    /**
     * Get RouteOptimization value.
     *
     * @return string|null
     */
    public function getRouteOptimization()
    {
        return $this->RouteOptimization;
    }

    /**
     * Set RouteOptimization value.
     *
     * @uses \EnumType\RouteOptimizeType::valueIsValid()
     * @uses \EnumType\RouteOptimizeType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $routeOptimization
     *
     * @return \StructType\RouteOptions
     */
    public function setRouteOptimization($routeOptimization = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\RouteOptimizeType::valueIsValid($routeOptimization)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $routeOptimization, implode(', ', \EnumType\RouteOptimizeType::getValidValues())), __LINE__);
        }
        $this->RouteOptimization = $routeOptimization;

        return $this;
    }

    /**
     * Get RoutingType value.
     *
     * @return string|null
     */
    public function getRoutingType()
    {
        return $this->RoutingType;
    }

    /**
     * Set RoutingType value.
     *
     * @uses \EnumType\RoutingType::valueIsValid()
     * @uses \EnumType\RoutingType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $routingType
     *
     * @return \StructType\RouteOptions
     */
    public function setRoutingType($routingType = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\RoutingType::valueIsValid($routingType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $routingType, implode(', ', \EnumType\RoutingType::getValidValues())), __LINE__);
        }
        $this->RoutingType = $routingType;

        return $this;
    }

    /**
     * Get SideOfStreetAdherence value.
     *
     * @return string|null
     */
    public function getSideOfStreetAdherence()
    {
        return $this->SideOfStreetAdherence;
    }

    /**
     * Set SideOfStreetAdherence value.
     *
     * @uses \EnumType\SideOfStreetAdherenceLevel::valueIsValid()
     * @uses \EnumType\SideOfStreetAdherenceLevel::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $sideOfStreetAdherence
     *
     * @return \StructType\RouteOptions
     */
    public function setSideOfStreetAdherence($sideOfStreetAdherence = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\SideOfStreetAdherenceLevel::valueIsValid($sideOfStreetAdherence)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $sideOfStreetAdherence, implode(', ', \EnumType\SideOfStreetAdherenceLevel::getValidValues())), __LINE__);
        }
        $this->SideOfStreetAdherence = $sideOfStreetAdherence;

        return $this;
    }

    /**
     * Get TollDiscourage value.
     *
     * @return bool|null
     */
    public function getTollDiscourage()
    {
        return $this->TollDiscourage;
    }

    /**
     * Set TollDiscourage value.
     *
     * @param bool $tollDiscourage
     *
     * @return \StructType\RouteOptions
     */
    public function setTollDiscourage($tollDiscourage = null)
    {
        $this->TollDiscourage = $tollDiscourage;

        return $this;
    }

    /**
     * Get TruckCfg value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TruckConfig|null
     */
    public function getTruckCfg()
    {
        return isset($this->TruckCfg) ? $this->TruckCfg : null;
    }

    /**
     * Set TruckCfg value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\TruckConfig $truckCfg
     *
     * @return \StructType\RouteOptions
     */
    public function setTruckCfg(\StructType\TruckConfig $truckCfg = null)
    {
        if (is_null($truckCfg) || (is_array($truckCfg) && empty($truckCfg))) {
            unset($this->TruckCfg);
        } else {
            $this->TruckCfg = $truckCfg;
        }

        return $this;
    }

    /**
     * Get UseAvoidsAndFavors value.
     *
     * @return bool|null
     */
    public function getUseAvoidsAndFavors()
    {
        return $this->UseAvoidsAndFavors;
    }

    /**
     * Set UseAvoidsAndFavors value.
     *
     * @param bool $useAvoidsAndFavors
     *
     * @return \StructType\RouteOptions
     */
    public function setUseAvoidsAndFavors($useAvoidsAndFavors = null)
    {
        $this->UseAvoidsAndFavors = $useAvoidsAndFavors;

        return $this;
    }

    /**
     * Get VehicleType value.
     *
     * @return string|null
     */
    public function getVehicleType()
    {
        return $this->VehicleType;
    }

    /**
     * Set VehicleType value.
     *
     * @uses \EnumType\VehicleType::valueIsValid()
     * @uses \EnumType\VehicleType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $vehicleType
     *
     * @return \StructType\RouteOptions
     */
    public function setVehicleType($vehicleType = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\VehicleType::valueIsValid($vehicleType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $vehicleType, implode(', ', \EnumType\VehicleType::getValidValues())), __LINE__);
        }
        $this->VehicleType = $vehicleType;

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
     * @return \StructType\RouteOptions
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
