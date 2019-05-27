<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ReportResponseBodyLegacy StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ReportResponseBodyLegacy.
 */
class ReportResponseBodyLegacy extends AbstractStructBase
{
    /**
     * The MileageReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfMileageReport
     */
    public $MileageReportsResponse;
    /**
     * The DetailReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfDetailReport
     */
    public $DetailReportsResponse;
    /**
     * The DirectionsReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfDirectionsReport
     */
    public $DirectionsReportsResponse;
    /**
     * The RoadReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfRoadReport
     */
    public $RoadReportsResponse;
    /**
     * The StateReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfStateReport
     */
    public $StateReportsResponse;
    /**
     * The LeastCostReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfLeastCostReport
     */
    public $LeastCostReportsResponse;
    /**
     * The GeoTunnelReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGeoTunnelReport
     */
    public $GeoTunnelReportsResponse;
    /**
     * The WeatherAlertsReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfWeatherAlertsReport
     */
    public $WeatherAlertsReportsResponse;
    /**
     * The CalculateMilesReportsResponse
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfCalculateMilesReport
     */
    public $CalculateMilesReportsResponse;

    /**
     * Constructor method for ReportResponseBodyLegacy.
     *
     * @uses ReportResponseBodyLegacy::setMileageReportsResponse()
     * @uses ReportResponseBodyLegacy::setDetailReportsResponse()
     * @uses ReportResponseBodyLegacy::setDirectionsReportsResponse()
     * @uses ReportResponseBodyLegacy::setRoadReportsResponse()
     * @uses ReportResponseBodyLegacy::setStateReportsResponse()
     * @uses ReportResponseBodyLegacy::setLeastCostReportsResponse()
     * @uses ReportResponseBodyLegacy::setGeoTunnelReportsResponse()
     * @uses ReportResponseBodyLegacy::setWeatherAlertsReportsResponse()
     * @uses ReportResponseBodyLegacy::setCalculateMilesReportsResponse()
     *
     * @param \ArrayType\ArrayOfMileageReport        $mileageReportsResponse
     * @param \ArrayType\ArrayOfDetailReport         $detailReportsResponse
     * @param \ArrayType\ArrayOfDirectionsReport     $directionsReportsResponse
     * @param \ArrayType\ArrayOfRoadReport           $roadReportsResponse
     * @param \ArrayType\ArrayOfStateReport          $stateReportsResponse
     * @param \ArrayType\ArrayOfLeastCostReport      $leastCostReportsResponse
     * @param \ArrayType\ArrayOfGeoTunnelReport      $geoTunnelReportsResponse
     * @param \ArrayType\ArrayOfWeatherAlertsReport  $weatherAlertsReportsResponse
     * @param \ArrayType\ArrayOfCalculateMilesReport $calculateMilesReportsResponse
     */
    public function __construct(\ArrayType\ArrayOfMileageReport $mileageReportsResponse = null, \ArrayType\ArrayOfDetailReport $detailReportsResponse = null, \ArrayType\ArrayOfDirectionsReport $directionsReportsResponse = null, \ArrayType\ArrayOfRoadReport $roadReportsResponse = null, \ArrayType\ArrayOfStateReport $stateReportsResponse = null, \ArrayType\ArrayOfLeastCostReport $leastCostReportsResponse = null, \ArrayType\ArrayOfGeoTunnelReport $geoTunnelReportsResponse = null, \ArrayType\ArrayOfWeatherAlertsReport $weatherAlertsReportsResponse = null, \ArrayType\ArrayOfCalculateMilesReport $calculateMilesReportsResponse = null)
    {
        $this
            ->setMileageReportsResponse($mileageReportsResponse)
            ->setDetailReportsResponse($detailReportsResponse)
            ->setDirectionsReportsResponse($directionsReportsResponse)
            ->setRoadReportsResponse($roadReportsResponse)
            ->setStateReportsResponse($stateReportsResponse)
            ->setLeastCostReportsResponse($leastCostReportsResponse)
            ->setGeoTunnelReportsResponse($geoTunnelReportsResponse)
            ->setWeatherAlertsReportsResponse($weatherAlertsReportsResponse)
            ->setCalculateMilesReportsResponse($calculateMilesReportsResponse);
    }

    /**
     * Get MileageReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfMileageReport|null
     */
    public function getMileageReportsResponse()
    {
        return isset($this->MileageReportsResponse) ? $this->MileageReportsResponse : null;
    }

    /**
     * Set MileageReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfMileageReport $mileageReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setMileageReportsResponse(\ArrayType\ArrayOfMileageReport $mileageReportsResponse = null)
    {
        if (is_null($mileageReportsResponse) || (is_array($mileageReportsResponse) && empty($mileageReportsResponse))) {
            unset($this->MileageReportsResponse);
        } else {
            $this->MileageReportsResponse = $mileageReportsResponse;
        }

        return $this;
    }

    /**
     * Get DetailReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfDetailReport|null
     */
    public function getDetailReportsResponse()
    {
        return isset($this->DetailReportsResponse) ? $this->DetailReportsResponse : null;
    }

    /**
     * Set DetailReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfDetailReport $detailReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setDetailReportsResponse(\ArrayType\ArrayOfDetailReport $detailReportsResponse = null)
    {
        if (is_null($detailReportsResponse) || (is_array($detailReportsResponse) && empty($detailReportsResponse))) {
            unset($this->DetailReportsResponse);
        } else {
            $this->DetailReportsResponse = $detailReportsResponse;
        }

        return $this;
    }

    /**
     * Get DirectionsReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfDirectionsReport|null
     */
    public function getDirectionsReportsResponse()
    {
        return isset($this->DirectionsReportsResponse) ? $this->DirectionsReportsResponse : null;
    }

    /**
     * Set DirectionsReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfDirectionsReport $directionsReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setDirectionsReportsResponse(\ArrayType\ArrayOfDirectionsReport $directionsReportsResponse = null)
    {
        if (is_null($directionsReportsResponse) || (is_array($directionsReportsResponse) && empty($directionsReportsResponse))) {
            unset($this->DirectionsReportsResponse);
        } else {
            $this->DirectionsReportsResponse = $directionsReportsResponse;
        }

        return $this;
    }

    /**
     * Get RoadReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfRoadReport|null
     */
    public function getRoadReportsResponse()
    {
        return isset($this->RoadReportsResponse) ? $this->RoadReportsResponse : null;
    }

    /**
     * Set RoadReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfRoadReport $roadReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setRoadReportsResponse(\ArrayType\ArrayOfRoadReport $roadReportsResponse = null)
    {
        if (is_null($roadReportsResponse) || (is_array($roadReportsResponse) && empty($roadReportsResponse))) {
            unset($this->RoadReportsResponse);
        } else {
            $this->RoadReportsResponse = $roadReportsResponse;
        }

        return $this;
    }

    /**
     * Get StateReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfStateReport|null
     */
    public function getStateReportsResponse()
    {
        return isset($this->StateReportsResponse) ? $this->StateReportsResponse : null;
    }

    /**
     * Set StateReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfStateReport $stateReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setStateReportsResponse(\ArrayType\ArrayOfStateReport $stateReportsResponse = null)
    {
        if (is_null($stateReportsResponse) || (is_array($stateReportsResponse) && empty($stateReportsResponse))) {
            unset($this->StateReportsResponse);
        } else {
            $this->StateReportsResponse = $stateReportsResponse;
        }

        return $this;
    }

    /**
     * Get LeastCostReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfLeastCostReport|null
     */
    public function getLeastCostReportsResponse()
    {
        return isset($this->LeastCostReportsResponse) ? $this->LeastCostReportsResponse : null;
    }

    /**
     * Set LeastCostReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfLeastCostReport $leastCostReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setLeastCostReportsResponse(\ArrayType\ArrayOfLeastCostReport $leastCostReportsResponse = null)
    {
        if (is_null($leastCostReportsResponse) || (is_array($leastCostReportsResponse) && empty($leastCostReportsResponse))) {
            unset($this->LeastCostReportsResponse);
        } else {
            $this->LeastCostReportsResponse = $leastCostReportsResponse;
        }

        return $this;
    }

    /**
     * Get GeoTunnelReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGeoTunnelReport|null
     */
    public function getGeoTunnelReportsResponse()
    {
        return isset($this->GeoTunnelReportsResponse) ? $this->GeoTunnelReportsResponse : null;
    }

    /**
     * Set GeoTunnelReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGeoTunnelReport $geoTunnelReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setGeoTunnelReportsResponse(\ArrayType\ArrayOfGeoTunnelReport $geoTunnelReportsResponse = null)
    {
        if (is_null($geoTunnelReportsResponse) || (is_array($geoTunnelReportsResponse) && empty($geoTunnelReportsResponse))) {
            unset($this->GeoTunnelReportsResponse);
        } else {
            $this->GeoTunnelReportsResponse = $geoTunnelReportsResponse;
        }

        return $this;
    }

    /**
     * Get WeatherAlertsReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfWeatherAlertsReport|null
     */
    public function getWeatherAlertsReportsResponse()
    {
        return isset($this->WeatherAlertsReportsResponse) ? $this->WeatherAlertsReportsResponse : null;
    }

    /**
     * Set WeatherAlertsReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfWeatherAlertsReport $weatherAlertsReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setWeatherAlertsReportsResponse(\ArrayType\ArrayOfWeatherAlertsReport $weatherAlertsReportsResponse = null)
    {
        if (is_null($weatherAlertsReportsResponse) || (is_array($weatherAlertsReportsResponse) && empty($weatherAlertsReportsResponse))) {
            unset($this->WeatherAlertsReportsResponse);
        } else {
            $this->WeatherAlertsReportsResponse = $weatherAlertsReportsResponse;
        }

        return $this;
    }

    /**
     * Get CalculateMilesReportsResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfCalculateMilesReport|null
     */
    public function getCalculateMilesReportsResponse()
    {
        return isset($this->CalculateMilesReportsResponse) ? $this->CalculateMilesReportsResponse : null;
    }

    /**
     * Set CalculateMilesReportsResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfCalculateMilesReport $calculateMilesReportsResponse
     *
     * @return \StructType\ReportResponseBodyLegacy
     */
    public function setCalculateMilesReportsResponse(\ArrayType\ArrayOfCalculateMilesReport $calculateMilesReportsResponse = null)
    {
        if (is_null($calculateMilesReportsResponse) || (is_array($calculateMilesReportsResponse) && empty($calculateMilesReportsResponse))) {
            unset($this->CalculateMilesReportsResponse);
        } else {
            $this->CalculateMilesReportsResponse = $calculateMilesReportsResponse;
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
     * @return \StructType\ReportResponseBodyLegacy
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
