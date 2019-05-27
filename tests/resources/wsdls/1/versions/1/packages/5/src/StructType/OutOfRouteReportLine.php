<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for OutOfRouteReportLine StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:OutOfRouteReportLine.
 */
class OutOfRouteReportLine extends AbstractStructBase
{
    /**
     * The CurrentLocation
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GeocodeOutputLocation
     */
    public $CurrentLocation;
    /**
     * The LMiles
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LMiles;
    /**
     * The TMiles
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TMiles;
    /**
     * The LCostMile
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LCostMile;
    /**
     * The TCostMile
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TCostMile;
    /**
     * The LHours
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LHours;
    /**
     * The THours
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $THours;
    /**
     * The LTolls
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LTolls;
    /**
     * The TTolls
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TTolls;
    /**
     * The OORMILE
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OORMILE;

    /**
     * Constructor method for OutOfRouteReportLine.
     *
     * @uses OutOfRouteReportLine::setCurrentLocation()
     * @uses OutOfRouteReportLine::setLMiles()
     * @uses OutOfRouteReportLine::setTMiles()
     * @uses OutOfRouteReportLine::setLCostMile()
     * @uses OutOfRouteReportLine::setTCostMile()
     * @uses OutOfRouteReportLine::setLHours()
     * @uses OutOfRouteReportLine::setTHours()
     * @uses OutOfRouteReportLine::setLTolls()
     * @uses OutOfRouteReportLine::setTTolls()
     * @uses OutOfRouteReportLine::setOORMILE()
     *
     * @param \StructType\GeocodeOutputLocation $currentLocation
     * @param string                            $lMiles
     * @param string                            $tMiles
     * @param string                            $lCostMile
     * @param string                            $tCostMile
     * @param string                            $lHours
     * @param string                            $tHours
     * @param string                            $lTolls
     * @param string                            $tTolls
     * @param string                            $oORMILE
     */
    public function __construct(\StructType\GeocodeOutputLocation $currentLocation = null, $lMiles = null, $tMiles = null, $lCostMile = null, $tCostMile = null, $lHours = null, $tHours = null, $lTolls = null, $tTolls = null, $oORMILE = null)
    {
        $this
            ->setCurrentLocation($currentLocation)
            ->setLMiles($lMiles)
            ->setTMiles($tMiles)
            ->setLCostMile($lCostMile)
            ->setTCostMile($tCostMile)
            ->setLHours($lHours)
            ->setTHours($tHours)
            ->setLTolls($lTolls)
            ->setTTolls($tTolls)
            ->setOORMILE($oORMILE);
    }

    /**
     * Get CurrentLocation value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GeocodeOutputLocation|null
     */
    public function getCurrentLocation()
    {
        return isset($this->CurrentLocation) ? $this->CurrentLocation : null;
    }

    /**
     * Set CurrentLocation value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GeocodeOutputLocation $currentLocation
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setCurrentLocation(\StructType\GeocodeOutputLocation $currentLocation = null)
    {
        if (is_null($currentLocation) || (is_array($currentLocation) && empty($currentLocation))) {
            unset($this->CurrentLocation);
        } else {
            $this->CurrentLocation = $currentLocation;
        }

        return $this;
    }

    /**
     * Get LMiles value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLMiles()
    {
        return isset($this->LMiles) ? $this->LMiles : null;
    }

    /**
     * Set LMiles value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $lMiles
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setLMiles($lMiles = null)
    {
        // validation for constraint: string
        if (!is_null($lMiles) && !is_string($lMiles)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lMiles)), __LINE__);
        }
        if (is_null($lMiles) || (is_array($lMiles) && empty($lMiles))) {
            unset($this->LMiles);
        } else {
            $this->LMiles = $lMiles;
        }

        return $this;
    }

    /**
     * Get TMiles value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTMiles()
    {
        return isset($this->TMiles) ? $this->TMiles : null;
    }

    /**
     * Set TMiles value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tMiles
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setTMiles($tMiles = null)
    {
        // validation for constraint: string
        if (!is_null($tMiles) && !is_string($tMiles)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tMiles)), __LINE__);
        }
        if (is_null($tMiles) || (is_array($tMiles) && empty($tMiles))) {
            unset($this->TMiles);
        } else {
            $this->TMiles = $tMiles;
        }

        return $this;
    }

    /**
     * Get LCostMile value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLCostMile()
    {
        return isset($this->LCostMile) ? $this->LCostMile : null;
    }

    /**
     * Set LCostMile value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $lCostMile
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setLCostMile($lCostMile = null)
    {
        // validation for constraint: string
        if (!is_null($lCostMile) && !is_string($lCostMile)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lCostMile)), __LINE__);
        }
        if (is_null($lCostMile) || (is_array($lCostMile) && empty($lCostMile))) {
            unset($this->LCostMile);
        } else {
            $this->LCostMile = $lCostMile;
        }

        return $this;
    }

    /**
     * Get TCostMile value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTCostMile()
    {
        return isset($this->TCostMile) ? $this->TCostMile : null;
    }

    /**
     * Set TCostMile value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tCostMile
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setTCostMile($tCostMile = null)
    {
        // validation for constraint: string
        if (!is_null($tCostMile) && !is_string($tCostMile)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tCostMile)), __LINE__);
        }
        if (is_null($tCostMile) || (is_array($tCostMile) && empty($tCostMile))) {
            unset($this->TCostMile);
        } else {
            $this->TCostMile = $tCostMile;
        }

        return $this;
    }

    /**
     * Get LHours value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLHours()
    {
        return isset($this->LHours) ? $this->LHours : null;
    }

    /**
     * Set LHours value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $lHours
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setLHours($lHours = null)
    {
        // validation for constraint: string
        if (!is_null($lHours) && !is_string($lHours)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lHours)), __LINE__);
        }
        if (is_null($lHours) || (is_array($lHours) && empty($lHours))) {
            unset($this->LHours);
        } else {
            $this->LHours = $lHours;
        }

        return $this;
    }

    /**
     * Get THours value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTHours()
    {
        return isset($this->THours) ? $this->THours : null;
    }

    /**
     * Set THours value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tHours
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setTHours($tHours = null)
    {
        // validation for constraint: string
        if (!is_null($tHours) && !is_string($tHours)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tHours)), __LINE__);
        }
        if (is_null($tHours) || (is_array($tHours) && empty($tHours))) {
            unset($this->THours);
        } else {
            $this->THours = $tHours;
        }

        return $this;
    }

    /**
     * Get LTolls value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLTolls()
    {
        return isset($this->LTolls) ? $this->LTolls : null;
    }

    /**
     * Set LTolls value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $lTolls
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setLTolls($lTolls = null)
    {
        // validation for constraint: string
        if (!is_null($lTolls) && !is_string($lTolls)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lTolls)), __LINE__);
        }
        if (is_null($lTolls) || (is_array($lTolls) && empty($lTolls))) {
            unset($this->LTolls);
        } else {
            $this->LTolls = $lTolls;
        }

        return $this;
    }

    /**
     * Get TTolls value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTTolls()
    {
        return isset($this->TTolls) ? $this->TTolls : null;
    }

    /**
     * Set TTolls value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tTolls
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setTTolls($tTolls = null)
    {
        // validation for constraint: string
        if (!is_null($tTolls) && !is_string($tTolls)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tTolls)), __LINE__);
        }
        if (is_null($tTolls) || (is_array($tTolls) && empty($tTolls))) {
            unset($this->TTolls);
        } else {
            $this->TTolls = $tTolls;
        }

        return $this;
    }

    /**
     * Get OORMILE value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOORMILE()
    {
        return isset($this->OORMILE) ? $this->OORMILE : null;
    }

    /**
     * Set OORMILE value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $oORMILE
     *
     * @return \StructType\OutOfRouteReportLine
     */
    public function setOORMILE($oORMILE = null)
    {
        // validation for constraint: string
        if (!is_null($oORMILE) && !is_string($oORMILE)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($oORMILE)), __LINE__);
        }
        if (is_null($oORMILE) || (is_array($oORMILE) && empty($oORMILE))) {
            unset($this->OORMILE);
        } else {
            $this->OORMILE = $oORMILE;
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
     * @return \StructType\OutOfRouteReportLine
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
