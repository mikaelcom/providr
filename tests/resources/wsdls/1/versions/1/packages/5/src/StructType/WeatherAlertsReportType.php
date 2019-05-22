<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for WeatherAlertsReportType StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:WeatherAlertsReportType.
 */
class WeatherAlertsReportType extends ReportType
{
    /**
     * The Urgency
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Urgency;
    /**
     * The Severity
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Severity;
    /**
     * The Certainty
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Certainty;
    /**
     * The EventNames
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfstring
     */
    public $EventNames;

    /**
     * Constructor method for WeatherAlertsReportType.
     *
     * @uses WeatherAlertsReportType::setUrgency()
     * @uses WeatherAlertsReportType::setSeverity()
     * @uses WeatherAlertsReportType::setCertainty()
     * @uses WeatherAlertsReportType::setEventNames()
     *
     * @param string                   $urgency
     * @param string                   $severity
     * @param string                   $certainty
     * @param \ArrayType\ArrayOfstring $eventNames
     */
    public function __construct($urgency = null, $severity = null, $certainty = null, \ArrayType\ArrayOfstring $eventNames = null)
    {
        $this
            ->setUrgency($urgency)
            ->setSeverity($severity)
            ->setCertainty($certainty)
            ->setEventNames($eventNames);
    }

    /**
     * Get Urgency value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getUrgency()
    {
        return isset($this->Urgency) ? $this->Urgency : null;
    }

    /**
     * Set Urgency value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @uses \EnumType\WeatherAlertUrgency::valueIsValid()
     * @uses \EnumType\WeatherAlertUrgency::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $urgency
     *
     * @return \StructType\WeatherAlertsReportType
     */
    public function setUrgency($urgency = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\WeatherAlertUrgency::valueIsValid($urgency)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $urgency, implode(', ', \EnumType\WeatherAlertUrgency::getValidValues())), __LINE__);
        }
        if (is_null($urgency) || (is_array($urgency) && empty($urgency))) {
            unset($this->Urgency);
        } else {
            $this->Urgency = $urgency;
        }

        return $this;
    }

    /**
     * Get Severity value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSeverity()
    {
        return isset($this->Severity) ? $this->Severity : null;
    }

    /**
     * Set Severity value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @uses \EnumType\WeatherAlertSeverity::valueIsValid()
     * @uses \EnumType\WeatherAlertSeverity::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $severity
     *
     * @return \StructType\WeatherAlertsReportType
     */
    public function setSeverity($severity = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\WeatherAlertSeverity::valueIsValid($severity)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $severity, implode(', ', \EnumType\WeatherAlertSeverity::getValidValues())), __LINE__);
        }
        if (is_null($severity) || (is_array($severity) && empty($severity))) {
            unset($this->Severity);
        } else {
            $this->Severity = $severity;
        }

        return $this;
    }

    /**
     * Get Certainty value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCertainty()
    {
        return isset($this->Certainty) ? $this->Certainty : null;
    }

    /**
     * Set Certainty value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @uses \EnumType\WeatherAlertCertainty::valueIsValid()
     * @uses \EnumType\WeatherAlertCertainty::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $certainty
     *
     * @return \StructType\WeatherAlertsReportType
     */
    public function setCertainty($certainty = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\WeatherAlertCertainty::valueIsValid($certainty)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $certainty, implode(', ', \EnumType\WeatherAlertCertainty::getValidValues())), __LINE__);
        }
        if (is_null($certainty) || (is_array($certainty) && empty($certainty))) {
            unset($this->Certainty);
        } else {
            $this->Certainty = $certainty;
        }

        return $this;
    }

    /**
     * Get EventNames value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfstring|null
     */
    public function getEventNames()
    {
        return isset($this->EventNames) ? $this->EventNames : null;
    }

    /**
     * Set EventNames value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfstring $eventNames
     *
     * @return \StructType\WeatherAlertsReportType
     */
    public function setEventNames(\ArrayType\ArrayOfstring $eventNames = null)
    {
        if (is_null($eventNames) || (is_array($eventNames) && empty($eventNames))) {
            unset($this->EventNames);
        } else {
            $this->EventNames = $eventNames;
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
     * @return \StructType\WeatherAlertsReportType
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
