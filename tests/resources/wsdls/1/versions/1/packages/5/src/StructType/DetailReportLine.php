<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for DetailReportLine StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:DetailReportLine.
 */
class DetailReportLine extends AbstractStructBase
{
    /**
     * The Warn
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Warn;
    /**
     * The ArState
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ArState;
    /**
     * The Stop
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Stop;
    /**
     * The State
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $State;
    /**
     * The Direction
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Direction;
    /**
     * The Route
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Route;
    /**
     * The Miles
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Miles;
    /**
     * The Time
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Time;
    /**
     * The InterCh
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $InterCh;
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
     * The LTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LTime;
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
     * The TTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TTime;
    /**
     * The LToll
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LToll;
    /**
     * The TToll
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TToll;
    /**
     * The TollPlazaAbbr
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TollPlazaAbbr;
    /**
     * The TollPlazaName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TollPlazaName;
    /**
     * The EtaEtd
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $EtaEtd;
    /**
     * The Info
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Info;
    /**
     * The Restriction
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Restriction;
    /**
     * The StartCoordinate
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $StartCoordinate;
    /**
     * The EndCoordinate
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $EndCoordinate;

    /**
     * Constructor method for DetailReportLine.
     *
     * @uses DetailReportLine::setWarn()
     * @uses DetailReportLine::setArState()
     * @uses DetailReportLine::setStop()
     * @uses DetailReportLine::setState()
     * @uses DetailReportLine::setDirection()
     * @uses DetailReportLine::setRoute()
     * @uses DetailReportLine::setMiles()
     * @uses DetailReportLine::setTime()
     * @uses DetailReportLine::setInterCh()
     * @uses DetailReportLine::setLMiles()
     * @uses DetailReportLine::setLTime()
     * @uses DetailReportLine::setTMiles()
     * @uses DetailReportLine::setTTime()
     * @uses DetailReportLine::setLToll()
     * @uses DetailReportLine::setTToll()
     * @uses DetailReportLine::setTollPlazaAbbr()
     * @uses DetailReportLine::setTollPlazaName()
     * @uses DetailReportLine::setEtaEtd()
     * @uses DetailReportLine::setInfo()
     * @uses DetailReportLine::setRestriction()
     * @uses DetailReportLine::setStartCoordinate()
     * @uses DetailReportLine::setEndCoordinate()
     *
     * @param string $warn
     * @param string $arState
     * @param string $stop
     * @param string $state
     * @param string $direction
     * @param string $route
     * @param string $miles
     * @param string $time
     * @param string $interCh
     * @param string $lMiles
     * @param string $lTime
     * @param string $tMiles
     * @param string $tTime
     * @param string $lToll
     * @param string $tToll
     * @param string $tollPlazaAbbr
     * @param string $tollPlazaName
     * @param string $etaEtd
     * @param string $info
     * @param string $restriction
     * @param string $startCoordinate
     * @param string $endCoordinate
     */
    public function __construct($warn = null, $arState = null, $stop = null, $state = null, $direction = null, $route = null, $miles = null, $time = null, $interCh = null, $lMiles = null, $lTime = null, $tMiles = null, $tTime = null, $lToll = null, $tToll = null, $tollPlazaAbbr = null, $tollPlazaName = null, $etaEtd = null, $info = null, $restriction = null, $startCoordinate = null, $endCoordinate = null)
    {
        $this
            ->setWarn($warn)
            ->setArState($arState)
            ->setStop($stop)
            ->setState($state)
            ->setDirection($direction)
            ->setRoute($route)
            ->setMiles($miles)
            ->setTime($time)
            ->setInterCh($interCh)
            ->setLMiles($lMiles)
            ->setLTime($lTime)
            ->setTMiles($tMiles)
            ->setTTime($tTime)
            ->setLToll($lToll)
            ->setTToll($tToll)
            ->setTollPlazaAbbr($tollPlazaAbbr)
            ->setTollPlazaName($tollPlazaName)
            ->setEtaEtd($etaEtd)
            ->setInfo($info)
            ->setRestriction($restriction)
            ->setStartCoordinate($startCoordinate)
            ->setEndCoordinate($endCoordinate);
    }

    /**
     * Get Warn value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getWarn()
    {
        return isset($this->Warn) ? $this->Warn : null;
    }

    /**
     * Set Warn value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $warn
     *
     * @return \StructType\DetailReportLine
     */
    public function setWarn($warn = null)
    {
        // validation for constraint: string
        if (!is_null($warn) && !is_string($warn)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($warn)), __LINE__);
        }
        if (is_null($warn) || (is_array($warn) && empty($warn))) {
            unset($this->Warn);
        } else {
            $this->Warn = $warn;
        }

        return $this;
    }

    /**
     * Get ArState value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getArState()
    {
        return isset($this->ArState) ? $this->ArState : null;
    }

    /**
     * Set ArState value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $arState
     *
     * @return \StructType\DetailReportLine
     */
    public function setArState($arState = null)
    {
        // validation for constraint: string
        if (!is_null($arState) && !is_string($arState)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($arState)), __LINE__);
        }
        if (is_null($arState) || (is_array($arState) && empty($arState))) {
            unset($this->ArState);
        } else {
            $this->ArState = $arState;
        }

        return $this;
    }

    /**
     * Get Stop value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getStop()
    {
        return isset($this->Stop) ? $this->Stop : null;
    }

    /**
     * Set Stop value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $stop
     *
     * @return \StructType\DetailReportLine
     */
    public function setStop($stop = null)
    {
        // validation for constraint: string
        if (!is_null($stop) && !is_string($stop)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($stop)), __LINE__);
        }
        if (is_null($stop) || (is_array($stop) && empty($stop))) {
            unset($this->Stop);
        } else {
            $this->Stop = $stop;
        }

        return $this;
    }

    /**
     * Get State value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getState()
    {
        return isset($this->State) ? $this->State : null;
    }

    /**
     * Set State value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $state
     *
     * @return \StructType\DetailReportLine
     */
    public function setState($state = null)
    {
        // validation for constraint: string
        if (!is_null($state) && !is_string($state)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($state)), __LINE__);
        }
        if (is_null($state) || (is_array($state) && empty($state))) {
            unset($this->State);
        } else {
            $this->State = $state;
        }

        return $this;
    }

    /**
     * Get Direction value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getDirection()
    {
        return isset($this->Direction) ? $this->Direction : null;
    }

    /**
     * Set Direction value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $direction
     *
     * @return \StructType\DetailReportLine
     */
    public function setDirection($direction = null)
    {
        // validation for constraint: string
        if (!is_null($direction) && !is_string($direction)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($direction)), __LINE__);
        }
        if (is_null($direction) || (is_array($direction) && empty($direction))) {
            unset($this->Direction);
        } else {
            $this->Direction = $direction;
        }

        return $this;
    }

    /**
     * Get Route value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getRoute()
    {
        return isset($this->Route) ? $this->Route : null;
    }

    /**
     * Set Route value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $route
     *
     * @return \StructType\DetailReportLine
     */
    public function setRoute($route = null)
    {
        // validation for constraint: string
        if (!is_null($route) && !is_string($route)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($route)), __LINE__);
        }
        if (is_null($route) || (is_array($route) && empty($route))) {
            unset($this->Route);
        } else {
            $this->Route = $route;
        }

        return $this;
    }

    /**
     * Get Miles value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMiles()
    {
        return isset($this->Miles) ? $this->Miles : null;
    }

    /**
     * Set Miles value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $miles
     *
     * @return \StructType\DetailReportLine
     */
    public function setMiles($miles = null)
    {
        // validation for constraint: string
        if (!is_null($miles) && !is_string($miles)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($miles)), __LINE__);
        }
        if (is_null($miles) || (is_array($miles) && empty($miles))) {
            unset($this->Miles);
        } else {
            $this->Miles = $miles;
        }

        return $this;
    }

    /**
     * Get Time value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTime()
    {
        return isset($this->Time) ? $this->Time : null;
    }

    /**
     * Set Time value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $time
     *
     * @return \StructType\DetailReportLine
     */
    public function setTime($time = null)
    {
        // validation for constraint: string
        if (!is_null($time) && !is_string($time)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($time)), __LINE__);
        }
        if (is_null($time) || (is_array($time) && empty($time))) {
            unset($this->Time);
        } else {
            $this->Time = $time;
        }

        return $this;
    }

    /**
     * Get InterCh value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getInterCh()
    {
        return isset($this->InterCh) ? $this->InterCh : null;
    }

    /**
     * Set InterCh value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $interCh
     *
     * @return \StructType\DetailReportLine
     */
    public function setInterCh($interCh = null)
    {
        // validation for constraint: string
        if (!is_null($interCh) && !is_string($interCh)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($interCh)), __LINE__);
        }
        if (is_null($interCh) || (is_array($interCh) && empty($interCh))) {
            unset($this->InterCh);
        } else {
            $this->InterCh = $interCh;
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
     * @return \StructType\DetailReportLine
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
     * Get LTime value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLTime()
    {
        return isset($this->LTime) ? $this->LTime : null;
    }

    /**
     * Set LTime value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $lTime
     *
     * @return \StructType\DetailReportLine
     */
    public function setLTime($lTime = null)
    {
        // validation for constraint: string
        if (!is_null($lTime) && !is_string($lTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lTime)), __LINE__);
        }
        if (is_null($lTime) || (is_array($lTime) && empty($lTime))) {
            unset($this->LTime);
        } else {
            $this->LTime = $lTime;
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
     * @return \StructType\DetailReportLine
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
     * Get TTime value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTTime()
    {
        return isset($this->TTime) ? $this->TTime : null;
    }

    /**
     * Set TTime value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tTime
     *
     * @return \StructType\DetailReportLine
     */
    public function setTTime($tTime = null)
    {
        // validation for constraint: string
        if (!is_null($tTime) && !is_string($tTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tTime)), __LINE__);
        }
        if (is_null($tTime) || (is_array($tTime) && empty($tTime))) {
            unset($this->TTime);
        } else {
            $this->TTime = $tTime;
        }

        return $this;
    }

    /**
     * Get LToll value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLToll()
    {
        return isset($this->LToll) ? $this->LToll : null;
    }

    /**
     * Set LToll value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $lToll
     *
     * @return \StructType\DetailReportLine
     */
    public function setLToll($lToll = null)
    {
        // validation for constraint: string
        if (!is_null($lToll) && !is_string($lToll)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lToll)), __LINE__);
        }
        if (is_null($lToll) || (is_array($lToll) && empty($lToll))) {
            unset($this->LToll);
        } else {
            $this->LToll = $lToll;
        }

        return $this;
    }

    /**
     * Get TToll value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTToll()
    {
        return isset($this->TToll) ? $this->TToll : null;
    }

    /**
     * Set TToll value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tToll
     *
     * @return \StructType\DetailReportLine
     */
    public function setTToll($tToll = null)
    {
        // validation for constraint: string
        if (!is_null($tToll) && !is_string($tToll)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tToll)), __LINE__);
        }
        if (is_null($tToll) || (is_array($tToll) && empty($tToll))) {
            unset($this->TToll);
        } else {
            $this->TToll = $tToll;
        }

        return $this;
    }

    /**
     * Get TollPlazaAbbr value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTollPlazaAbbr()
    {
        return isset($this->TollPlazaAbbr) ? $this->TollPlazaAbbr : null;
    }

    /**
     * Set TollPlazaAbbr value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tollPlazaAbbr
     *
     * @return \StructType\DetailReportLine
     */
    public function setTollPlazaAbbr($tollPlazaAbbr = null)
    {
        // validation for constraint: string
        if (!is_null($tollPlazaAbbr) && !is_string($tollPlazaAbbr)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tollPlazaAbbr)), __LINE__);
        }
        if (is_null($tollPlazaAbbr) || (is_array($tollPlazaAbbr) && empty($tollPlazaAbbr))) {
            unset($this->TollPlazaAbbr);
        } else {
            $this->TollPlazaAbbr = $tollPlazaAbbr;
        }

        return $this;
    }

    /**
     * Get TollPlazaName value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTollPlazaName()
    {
        return isset($this->TollPlazaName) ? $this->TollPlazaName : null;
    }

    /**
     * Set TollPlazaName value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tollPlazaName
     *
     * @return \StructType\DetailReportLine
     */
    public function setTollPlazaName($tollPlazaName = null)
    {
        // validation for constraint: string
        if (!is_null($tollPlazaName) && !is_string($tollPlazaName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tollPlazaName)), __LINE__);
        }
        if (is_null($tollPlazaName) || (is_array($tollPlazaName) && empty($tollPlazaName))) {
            unset($this->TollPlazaName);
        } else {
            $this->TollPlazaName = $tollPlazaName;
        }

        return $this;
    }

    /**
     * Get EtaEtd value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEtaEtd()
    {
        return isset($this->EtaEtd) ? $this->EtaEtd : null;
    }

    /**
     * Set EtaEtd value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $etaEtd
     *
     * @return \StructType\DetailReportLine
     */
    public function setEtaEtd($etaEtd = null)
    {
        // validation for constraint: string
        if (!is_null($etaEtd) && !is_string($etaEtd)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($etaEtd)), __LINE__);
        }
        if (is_null($etaEtd) || (is_array($etaEtd) && empty($etaEtd))) {
            unset($this->EtaEtd);
        } else {
            $this->EtaEtd = $etaEtd;
        }

        return $this;
    }

    /**
     * Get Info value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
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
     * @param string $info
     *
     * @return \StructType\DetailReportLine
     */
    public function setInfo($info = null)
    {
        // validation for constraint: string
        if (!is_null($info) && !is_string($info)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($info)), __LINE__);
        }
        if (is_null($info) || (is_array($info) && empty($info))) {
            unset($this->Info);
        } else {
            $this->Info = $info;
        }

        return $this;
    }

    /**
     * Get Restriction value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getRestriction()
    {
        return isset($this->Restriction) ? $this->Restriction : null;
    }

    /**
     * Set Restriction value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $restriction
     *
     * @return \StructType\DetailReportLine
     */
    public function setRestriction($restriction = null)
    {
        // validation for constraint: string
        if (!is_null($restriction) && !is_string($restriction)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($restriction)), __LINE__);
        }
        if (is_null($restriction) || (is_array($restriction) && empty($restriction))) {
            unset($this->Restriction);
        } else {
            $this->Restriction = $restriction;
        }

        return $this;
    }

    /**
     * Get StartCoordinate value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getStartCoordinate()
    {
        return isset($this->StartCoordinate) ? $this->StartCoordinate : null;
    }

    /**
     * Set StartCoordinate value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $startCoordinate
     *
     * @return \StructType\DetailReportLine
     */
    public function setStartCoordinate($startCoordinate = null)
    {
        // validation for constraint: string
        if (!is_null($startCoordinate) && !is_string($startCoordinate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($startCoordinate)), __LINE__);
        }
        if (is_null($startCoordinate) || (is_array($startCoordinate) && empty($startCoordinate))) {
            unset($this->StartCoordinate);
        } else {
            $this->StartCoordinate = $startCoordinate;
        }

        return $this;
    }

    /**
     * Get EndCoordinate value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEndCoordinate()
    {
        return isset($this->EndCoordinate) ? $this->EndCoordinate : null;
    }

    /**
     * Set EndCoordinate value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $endCoordinate
     *
     * @return \StructType\DetailReportLine
     */
    public function setEndCoordinate($endCoordinate = null)
    {
        // validation for constraint: string
        if (!is_null($endCoordinate) && !is_string($endCoordinate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($endCoordinate)), __LINE__);
        }
        if (is_null($endCoordinate) || (is_array($endCoordinate) && empty($endCoordinate))) {
            unset($this->EndCoordinate);
        } else {
            $this->EndCoordinate = $endCoordinate;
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
     * @return \StructType\DetailReportLine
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
