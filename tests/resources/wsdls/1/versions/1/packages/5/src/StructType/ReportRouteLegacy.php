<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ReportRouteLegacy StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ReportRouteLegacy.
 */
class ReportRouteLegacy extends Route
{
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
     * The MileageReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\MileageReportType
     */
    public $MileageReportRequest;
    /**
     * The DetailReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\DetailReportType
     */
    public $DetailReportRequest;
    /**
     * The DirectionsReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\DirectionsReportType
     */
    public $DirectionsReportRequest;
    /**
     * The RoadReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RoadReportType
     */
    public $RoadReportRequest;
    /**
     * The StateReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\StateReportType
     */
    public $StateReportRequest;
    /**
     * The LeastCostReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LeastCostReportType
     */
    public $LeastCostReportRequest;
    /**
     * The GeoTunnelReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GeoTunnelReportType
     */
    public $GeoTunnelReportRequest;
    /**
     * The WeatherAlertsReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\WeatherAlertsReportType
     */
    public $WeatherAlertsReportRequest;
    /**
     * The CalculateMilesReportRequest
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CalculateMilesReportType
     */
    public $CalculateMilesReportRequest;

    /**
     * Constructor method for ReportRouteLegacy.
     *
     * @uses ReportRouteLegacy::setReportingOptions()
     * @uses ReportRouteLegacy::setMileageReportRequest()
     * @uses ReportRouteLegacy::setDetailReportRequest()
     * @uses ReportRouteLegacy::setDirectionsReportRequest()
     * @uses ReportRouteLegacy::setRoadReportRequest()
     * @uses ReportRouteLegacy::setStateReportRequest()
     * @uses ReportRouteLegacy::setLeastCostReportRequest()
     * @uses ReportRouteLegacy::setGeoTunnelReportRequest()
     * @uses ReportRouteLegacy::setWeatherAlertsReportRequest()
     * @uses ReportRouteLegacy::setCalculateMilesReportRequest()
     *
     * @param \StructType\ReportOptions            $reportingOptions
     * @param \StructType\MileageReportType        $mileageReportRequest
     * @param \StructType\DetailReportType         $detailReportRequest
     * @param \StructType\DirectionsReportType     $directionsReportRequest
     * @param \StructType\RoadReportType           $roadReportRequest
     * @param \StructType\StateReportType          $stateReportRequest
     * @param \StructType\LeastCostReportType      $leastCostReportRequest
     * @param \StructType\GeoTunnelReportType      $geoTunnelReportRequest
     * @param \StructType\WeatherAlertsReportType  $weatherAlertsReportRequest
     * @param \StructType\CalculateMilesReportType $calculateMilesReportRequest
     */
    public function __construct(\StructType\ReportOptions $reportingOptions = null, \StructType\MileageReportType $mileageReportRequest = null, \StructType\DetailReportType $detailReportRequest = null, \StructType\DirectionsReportType $directionsReportRequest = null, \StructType\RoadReportType $roadReportRequest = null, \StructType\StateReportType $stateReportRequest = null, \StructType\LeastCostReportType $leastCostReportRequest = null, \StructType\GeoTunnelReportType $geoTunnelReportRequest = null, \StructType\WeatherAlertsReportType $weatherAlertsReportRequest = null, \StructType\CalculateMilesReportType $calculateMilesReportRequest = null)
    {
        $this
            ->setReportingOptions($reportingOptions)
            ->setMileageReportRequest($mileageReportRequest)
            ->setDetailReportRequest($detailReportRequest)
            ->setDirectionsReportRequest($directionsReportRequest)
            ->setRoadReportRequest($roadReportRequest)
            ->setStateReportRequest($stateReportRequest)
            ->setLeastCostReportRequest($leastCostReportRequest)
            ->setGeoTunnelReportRequest($geoTunnelReportRequest)
            ->setWeatherAlertsReportRequest($weatherAlertsReportRequest)
            ->setCalculateMilesReportRequest($calculateMilesReportRequest);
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
     * @return \StructType\ReportRouteLegacy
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
     * Get MileageReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\MileageReportType|null
     */
    public function getMileageReportRequest()
    {
        return isset($this->MileageReportRequest) ? $this->MileageReportRequest : null;
    }

    /**
     * Set MileageReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\MileageReportType $mileageReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setMileageReportRequest(\StructType\MileageReportType $mileageReportRequest = null)
    {
        if (is_null($mileageReportRequest) || (is_array($mileageReportRequest) && empty($mileageReportRequest))) {
            unset($this->MileageReportRequest);
        } else {
            $this->MileageReportRequest = $mileageReportRequest;
        }

        return $this;
    }

    /**
     * Get DetailReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\DetailReportType|null
     */
    public function getDetailReportRequest()
    {
        return isset($this->DetailReportRequest) ? $this->DetailReportRequest : null;
    }

    /**
     * Set DetailReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\DetailReportType $detailReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setDetailReportRequest(\StructType\DetailReportType $detailReportRequest = null)
    {
        if (is_null($detailReportRequest) || (is_array($detailReportRequest) && empty($detailReportRequest))) {
            unset($this->DetailReportRequest);
        } else {
            $this->DetailReportRequest = $detailReportRequest;
        }

        return $this;
    }

    /**
     * Get DirectionsReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\DirectionsReportType|null
     */
    public function getDirectionsReportRequest()
    {
        return isset($this->DirectionsReportRequest) ? $this->DirectionsReportRequest : null;
    }

    /**
     * Set DirectionsReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\DirectionsReportType $directionsReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setDirectionsReportRequest(\StructType\DirectionsReportType $directionsReportRequest = null)
    {
        if (is_null($directionsReportRequest) || (is_array($directionsReportRequest) && empty($directionsReportRequest))) {
            unset($this->DirectionsReportRequest);
        } else {
            $this->DirectionsReportRequest = $directionsReportRequest;
        }

        return $this;
    }

    /**
     * Get RoadReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RoadReportType|null
     */
    public function getRoadReportRequest()
    {
        return isset($this->RoadReportRequest) ? $this->RoadReportRequest : null;
    }

    /**
     * Set RoadReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\RoadReportType $roadReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setRoadReportRequest(\StructType\RoadReportType $roadReportRequest = null)
    {
        if (is_null($roadReportRequest) || (is_array($roadReportRequest) && empty($roadReportRequest))) {
            unset($this->RoadReportRequest);
        } else {
            $this->RoadReportRequest = $roadReportRequest;
        }

        return $this;
    }

    /**
     * Get StateReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\StateReportType|null
     */
    public function getStateReportRequest()
    {
        return isset($this->StateReportRequest) ? $this->StateReportRequest : null;
    }

    /**
     * Set StateReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\StateReportType $stateReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setStateReportRequest(\StructType\StateReportType $stateReportRequest = null)
    {
        if (is_null($stateReportRequest) || (is_array($stateReportRequest) && empty($stateReportRequest))) {
            unset($this->StateReportRequest);
        } else {
            $this->StateReportRequest = $stateReportRequest;
        }

        return $this;
    }

    /**
     * Get LeastCostReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LeastCostReportType|null
     */
    public function getLeastCostReportRequest()
    {
        return isset($this->LeastCostReportRequest) ? $this->LeastCostReportRequest : null;
    }

    /**
     * Set LeastCostReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\LeastCostReportType $leastCostReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setLeastCostReportRequest(\StructType\LeastCostReportType $leastCostReportRequest = null)
    {
        if (is_null($leastCostReportRequest) || (is_array($leastCostReportRequest) && empty($leastCostReportRequest))) {
            unset($this->LeastCostReportRequest);
        } else {
            $this->LeastCostReportRequest = $leastCostReportRequest;
        }

        return $this;
    }

    /**
     * Get GeoTunnelReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GeoTunnelReportType|null
     */
    public function getGeoTunnelReportRequest()
    {
        return isset($this->GeoTunnelReportRequest) ? $this->GeoTunnelReportRequest : null;
    }

    /**
     * Set GeoTunnelReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GeoTunnelReportType $geoTunnelReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setGeoTunnelReportRequest(\StructType\GeoTunnelReportType $geoTunnelReportRequest = null)
    {
        if (is_null($geoTunnelReportRequest) || (is_array($geoTunnelReportRequest) && empty($geoTunnelReportRequest))) {
            unset($this->GeoTunnelReportRequest);
        } else {
            $this->GeoTunnelReportRequest = $geoTunnelReportRequest;
        }

        return $this;
    }

    /**
     * Get WeatherAlertsReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\WeatherAlertsReportType|null
     */
    public function getWeatherAlertsReportRequest()
    {
        return isset($this->WeatherAlertsReportRequest) ? $this->WeatherAlertsReportRequest : null;
    }

    /**
     * Set WeatherAlertsReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\WeatherAlertsReportType $weatherAlertsReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setWeatherAlertsReportRequest(\StructType\WeatherAlertsReportType $weatherAlertsReportRequest = null)
    {
        if (is_null($weatherAlertsReportRequest) || (is_array($weatherAlertsReportRequest) && empty($weatherAlertsReportRequest))) {
            unset($this->WeatherAlertsReportRequest);
        } else {
            $this->WeatherAlertsReportRequest = $weatherAlertsReportRequest;
        }

        return $this;
    }

    /**
     * Get CalculateMilesReportRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CalculateMilesReportType|null
     */
    public function getCalculateMilesReportRequest()
    {
        return isset($this->CalculateMilesReportRequest) ? $this->CalculateMilesReportRequest : null;
    }

    /**
     * Set CalculateMilesReportRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\CalculateMilesReportType $calculateMilesReportRequest
     *
     * @return \StructType\ReportRouteLegacy
     */
    public function setCalculateMilesReportRequest(\StructType\CalculateMilesReportType $calculateMilesReportRequest = null)
    {
        if (is_null($calculateMilesReportRequest) || (is_array($calculateMilesReportRequest) && empty($calculateMilesReportRequest))) {
            unset($this->CalculateMilesReportRequest);
        } else {
            $this->CalculateMilesReportRequest = $calculateMilesReportRequest;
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
     * @return \StructType\ReportRouteLegacy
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
