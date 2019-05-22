<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StopProcessByServiceDefinedTimeType StructType
 * Meta informations extracted from the WSDL
 * - documentation: A service-specific time mechanism specifies when a process is required to stop. | The service shall wait for an event to stop the process. The actual event depends on the service implementation. A service shall support this type.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class StopProcessByServiceDefinedTimeType extends StopProcessType
{
    /**
     * The actualStopTime
     * Meta informations extracted from the WSDL
     * - documentation: Actual time that the process stopped. | If supported, the value shall be provided on completion of the process. | Required | Support or not. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $actualStopTime;
    /**
     * The actualStopMark
     * Meta informations extracted from the WSDL
     * - documentation: Time mark indicating the time that the process stopped as a value measured along the the associated audio and/or video stream. | Required | Support or not. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TimeType
     */
    public $actualStopMark;

    /**
     * Constructor method for StopProcessByServiceDefinedTimeType.
     *
     * @uses StopProcessByServiceDefinedTimeType::setActualStopTime()
     * @uses StopProcessByServiceDefinedTimeType::setActualStopMark()
     *
     * @param string                       $actualStopTime
     * @param \Capture\StructType\TimeType $actualStopMark
     */
    public function __construct($actualStopTime = null, \Capture\StructType\TimeType $actualStopMark = null)
    {
        $this
            ->setActualStopTime($actualStopTime)
            ->setActualStopMark($actualStopMark);
    }

    /**
     * Get actualStopTime value.
     *
     * @return string|null
     */
    public function getActualStopTime()
    {
        return $this->actualStopTime;
    }

    /**
     * Set actualStopTime value.
     *
     * @param string $actualStopTime
     *
     * @return \Capture\StructType\StopProcessByServiceDefinedTimeType
     */
    public function setActualStopTime($actualStopTime = null)
    {
        // validation for constraint: string
        if (!is_null($actualStopTime) && !is_string($actualStopTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($actualStopTime)), __LINE__);
        }
        $this->actualStopTime = $actualStopTime;

        return $this;
    }

    /**
     * Get actualStopMark value.
     *
     * @return \Capture\StructType\TimeType|null
     */
    public function getActualStopMark()
    {
        return $this->actualStopMark;
    }

    /**
     * Set actualStopMark value.
     *
     * @param \Capture\StructType\TimeType $actualStopMark
     *
     * @return \Capture\StructType\StopProcessByServiceDefinedTimeType
     */
    public function setActualStopMark(\Capture\StructType\TimeType $actualStopMark = null)
    {
        $this->actualStopMark = $actualStopMark;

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
     * @return \Capture\StructType\StopProcessByServiceDefinedTimeType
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
