<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ETAOutOfRouteRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ETAOutOfRouteRequestBody.
 */
class ETAOutOfRouteRequestBody extends AbstractStructBase
{
    /**
     * The RouteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $RouteID;
    /**
     * The Origin
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\StopLocation
     */
    public $Origin;
    /**
     * The Destination
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\StopLocation
     */
    public $Destination;
    /**
     * The CurrentLocations
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfStopLocation
     */
    public $CurrentLocations;
    /**
     * The RoutingOptions
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RouteOptions
     */
    public $RoutingOptions;
    /**
     * The ReportingOptions
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ReportOptions
     */
    public $ReportingOptions;

    /**
     * Constructor method for ETAOutOfRouteRequestBody.
     *
     * @uses ETAOutOfRouteRequestBody::setRouteID()
     * @uses ETAOutOfRouteRequestBody::setOrigin()
     * @uses ETAOutOfRouteRequestBody::setDestination()
     * @uses ETAOutOfRouteRequestBody::setCurrentLocations()
     * @uses ETAOutOfRouteRequestBody::setRoutingOptions()
     * @uses ETAOutOfRouteRequestBody::setReportingOptions()
     *
     * @param string                         $routeID
     * @param \StructType\StopLocation       $origin
     * @param \StructType\StopLocation       $destination
     * @param \ArrayType\ArrayOfStopLocation $currentLocations
     * @param \StructType\RouteOptions       $routingOptions
     * @param \StructType\ReportOptions      $reportingOptions
     */
    public function __construct($routeID = null, \StructType\StopLocation $origin = null, \StructType\StopLocation $destination = null, \ArrayType\ArrayOfStopLocation $currentLocations = null, \StructType\RouteOptions $routingOptions = null, \StructType\ReportOptions $reportingOptions = null)
    {
        $this
            ->setRouteID($routeID)
            ->setOrigin($origin)
            ->setDestination($destination)
            ->setCurrentLocations($currentLocations)
            ->setRoutingOptions($routingOptions)
            ->setReportingOptions($reportingOptions);
    }

    /**
     * Get RouteID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getRouteID()
    {
        return isset($this->RouteID) ? $this->RouteID : null;
    }

    /**
     * Set RouteID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $routeID
     *
     * @return \StructType\ETAOutOfRouteRequestBody
     */
    public function setRouteID($routeID = null)
    {
        // validation for constraint: string
        if (!is_null($routeID) && !is_string($routeID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($routeID)), __LINE__);
        }
        if (is_null($routeID) || (is_array($routeID) && empty($routeID))) {
            unset($this->RouteID);
        } else {
            $this->RouteID = $routeID;
        }

        return $this;
    }

    /**
     * Get Origin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\StopLocation|null
     */
    public function getOrigin()
    {
        return isset($this->Origin) ? $this->Origin : null;
    }

    /**
     * Set Origin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\StopLocation $origin
     *
     * @return \StructType\ETAOutOfRouteRequestBody
     */
    public function setOrigin(\StructType\StopLocation $origin = null)
    {
        if (is_null($origin) || (is_array($origin) && empty($origin))) {
            unset($this->Origin);
        } else {
            $this->Origin = $origin;
        }

        return $this;
    }

    /**
     * Get Destination value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\StopLocation|null
     */
    public function getDestination()
    {
        return isset($this->Destination) ? $this->Destination : null;
    }

    /**
     * Set Destination value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\StopLocation $destination
     *
     * @return \StructType\ETAOutOfRouteRequestBody
     */
    public function setDestination(\StructType\StopLocation $destination = null)
    {
        if (is_null($destination) || (is_array($destination) && empty($destination))) {
            unset($this->Destination);
        } else {
            $this->Destination = $destination;
        }

        return $this;
    }

    /**
     * Get CurrentLocations value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfStopLocation|null
     */
    public function getCurrentLocations()
    {
        return isset($this->CurrentLocations) ? $this->CurrentLocations : null;
    }

    /**
     * Set CurrentLocations value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfStopLocation $currentLocations
     *
     * @return \StructType\ETAOutOfRouteRequestBody
     */
    public function setCurrentLocations(\ArrayType\ArrayOfStopLocation $currentLocations = null)
    {
        if (is_null($currentLocations) || (is_array($currentLocations) && empty($currentLocations))) {
            unset($this->CurrentLocations);
        } else {
            $this->CurrentLocations = $currentLocations;
        }

        return $this;
    }

    /**
     * Get RoutingOptions value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RouteOptions|null
     */
    public function getRoutingOptions()
    {
        return isset($this->RoutingOptions) ? $this->RoutingOptions : null;
    }

    /**
     * Set RoutingOptions value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\RouteOptions $routingOptions
     *
     * @return \StructType\ETAOutOfRouteRequestBody
     */
    public function setRoutingOptions(\StructType\RouteOptions $routingOptions = null)
    {
        if (is_null($routingOptions) || (is_array($routingOptions) && empty($routingOptions))) {
            unset($this->RoutingOptions);
        } else {
            $this->RoutingOptions = $routingOptions;
        }

        return $this;
    }

    /**
     * Get ReportingOptions value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ReportOptions|null
     */
    public function getReportingOptions()
    {
        return isset($this->ReportingOptions) ? $this->ReportingOptions : null;
    }

    /**
     * Set ReportingOptions value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ReportOptions $reportingOptions
     *
     * @return \StructType\ETAOutOfRouteRequestBody
     */
    public function setReportingOptions(\StructType\ReportOptions $reportingOptions = null)
    {
        if (is_null($reportingOptions) || (is_array($reportingOptions) && empty($reportingOptions))) {
            unset($this->ReportingOptions);
        } else {
            $this->ReportingOptions = $reportingOptions;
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
     * @return \StructType\ETAOutOfRouteRequestBody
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
