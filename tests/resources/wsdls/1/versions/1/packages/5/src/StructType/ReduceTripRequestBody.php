<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ReduceTripRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ReduceTripRequestBody.
 */
class ReduceTripRequestBody extends AbstractStructBase
{
    /**
     * The ExtendedOptions
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\SharedOptions
     */
    public $ExtendedOptions;
    /**
     * The HighwayOnly
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $HighwayOnly;
    /**
     * The OffRouteMiles
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var float
     */
    public $OffRouteMiles;
    /**
     * The Region
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $Region;
    /**
     * The ReportType
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ReportType
     */
    public $ReportType;
    /**
     * The RoutePings
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfCoordinates
     */
    public $RoutePings;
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
     * Constructor method for ReduceTripRequestBody.
     *
     * @uses ReduceTripRequestBody::setExtendedOptions()
     * @uses ReduceTripRequestBody::setHighwayOnly()
     * @uses ReduceTripRequestBody::setOffRouteMiles()
     * @uses ReduceTripRequestBody::setRegion()
     * @uses ReduceTripRequestBody::setReportType()
     * @uses ReduceTripRequestBody::setRoutePings()
     * @uses ReduceTripRequestBody::setRoutingOptions()
     *
     * @param \StructType\SharedOptions     $extendedOptions
     * @param bool                          $highwayOnly
     * @param float                         $offRouteMiles
     * @param string                        $region
     * @param \StructType\ReportType        $reportType
     * @param \ArrayType\ArrayOfCoordinates $routePings
     * @param \StructType\RouteOptions      $routingOptions
     */
    public function __construct(\StructType\SharedOptions $extendedOptions = null, $highwayOnly = null, $offRouteMiles = null, $region = null, \StructType\ReportType $reportType = null, \ArrayType\ArrayOfCoordinates $routePings = null, \StructType\RouteOptions $routingOptions = null)
    {
        $this
            ->setExtendedOptions($extendedOptions)
            ->setHighwayOnly($highwayOnly)
            ->setOffRouteMiles($offRouteMiles)
            ->setRegion($region)
            ->setReportType($reportType)
            ->setRoutePings($routePings)
            ->setRoutingOptions($routingOptions);
    }

    /**
     * Get ExtendedOptions value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\SharedOptions|null
     */
    public function getExtendedOptions()
    {
        return isset($this->ExtendedOptions) ? $this->ExtendedOptions : null;
    }

    /**
     * Set ExtendedOptions value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\SharedOptions $extendedOptions
     *
     * @return \StructType\ReduceTripRequestBody
     */
    public function setExtendedOptions(\StructType\SharedOptions $extendedOptions = null)
    {
        if (is_null($extendedOptions) || (is_array($extendedOptions) && empty($extendedOptions))) {
            unset($this->ExtendedOptions);
        } else {
            $this->ExtendedOptions = $extendedOptions;
        }

        return $this;
    }

    /**
     * Get HighwayOnly value.
     *
     * @return bool|null
     */
    public function getHighwayOnly()
    {
        return $this->HighwayOnly;
    }

    /**
     * Set HighwayOnly value.
     *
     * @param bool $highwayOnly
     *
     * @return \StructType\ReduceTripRequestBody
     */
    public function setHighwayOnly($highwayOnly = null)
    {
        $this->HighwayOnly = $highwayOnly;

        return $this;
    }

    /**
     * Get OffRouteMiles value.
     *
     * @return float|null
     */
    public function getOffRouteMiles()
    {
        return $this->OffRouteMiles;
    }

    /**
     * Set OffRouteMiles value.
     *
     * @param float $offRouteMiles
     *
     * @return \StructType\ReduceTripRequestBody
     */
    public function setOffRouteMiles($offRouteMiles = null)
    {
        $this->OffRouteMiles = $offRouteMiles;

        return $this;
    }

    /**
     * Get Region value.
     *
     * @return string|null
     */
    public function getRegion()
    {
        return $this->Region;
    }

    /**
     * Set Region value.
     *
     * @uses \EnumType\DataRegion::valueIsValid()
     * @uses \EnumType\DataRegion::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $region
     *
     * @return \StructType\ReduceTripRequestBody
     */
    public function setRegion($region = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\DataRegion::valueIsValid($region)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $region, implode(', ', \EnumType\DataRegion::getValidValues())), __LINE__);
        }
        $this->Region = $region;

        return $this;
    }

    /**
     * Get ReportType value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ReportType|null
     */
    public function getReportType()
    {
        return isset($this->ReportType) ? $this->ReportType : null;
    }

    /**
     * Set ReportType value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\ReportType $reportType
     *
     * @return \StructType\ReduceTripRequestBody
     */
    public function setReportType(\StructType\ReportType $reportType = null)
    {
        if (is_null($reportType) || (is_array($reportType) && empty($reportType))) {
            unset($this->ReportType);
        } else {
            $this->ReportType = $reportType;
        }

        return $this;
    }

    /**
     * Get RoutePings value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfCoordinates|null
     */
    public function getRoutePings()
    {
        return isset($this->RoutePings) ? $this->RoutePings : null;
    }

    /**
     * Set RoutePings value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfCoordinates $routePings
     *
     * @return \StructType\ReduceTripRequestBody
     */
    public function setRoutePings(\ArrayType\ArrayOfCoordinates $routePings = null)
    {
        if (is_null($routePings) || (is_array($routePings) && empty($routePings))) {
            unset($this->RoutePings);
        } else {
            $this->RoutePings = $routePings;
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
     * @return \StructType\ReduceTripRequestBody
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\ReduceTripRequestBody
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
