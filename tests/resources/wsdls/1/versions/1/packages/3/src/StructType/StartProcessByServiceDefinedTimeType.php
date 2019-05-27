<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for StartProcessByServiceDefinedTimeType StructType
 * Meta informations extracted from the WSDL
 * - documentation: A service-specific time mechanism specifies when a process is required to start. | The service shall wait for an event to start the process. The actual event depends on the service implementation. A service shall support this type.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class StartProcessByServiceDefinedTimeType extends StartProcessType
{
    /**
     * The actualStartTime
     * Meta informations extracted from the WSDL
     * - documentation: Actual time that the process started. | If supported, the value shall be provided on completion of the process. | Required | Support or not. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $actualStartTime;
    /**
     * The actualStartMark
     * Meta informations extracted from the WSDL
     * - documentation: Time mark indicating the time that the process started as a value measured along the associated audio and/or video stream. | Required | Support or not. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TimeType
     */
    public $actualStartMark;

    /**
     * Constructor method for StartProcessByServiceDefinedTimeType.
     *
     * @uses StartProcessByServiceDefinedTimeType::setActualStartTime()
     * @uses StartProcessByServiceDefinedTimeType::setActualStartMark()
     *
     * @param string                       $actualStartTime
     * @param \Capture\StructType\TimeType $actualStartMark
     */
    public function __construct($actualStartTime = null, \Capture\StructType\TimeType $actualStartMark = null)
    {
        $this
            ->setActualStartTime($actualStartTime)
            ->setActualStartMark($actualStartMark);
    }

    /**
     * Get actualStartTime value.
     *
     * @return string|null
     */
    public function getActualStartTime()
    {
        return $this->actualStartTime;
    }

    /**
     * Set actualStartTime value.
     *
     * @param string $actualStartTime
     *
     * @return \Capture\StructType\StartProcessByServiceDefinedTimeType
     */
    public function setActualStartTime($actualStartTime = null)
    {
        // validation for constraint: string
        if (!is_null($actualStartTime) && !is_string($actualStartTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($actualStartTime)), __LINE__);
        }
        $this->actualStartTime = $actualStartTime;

        return $this;
    }

    /**
     * Get actualStartMark value.
     *
     * @return \Capture\StructType\TimeType|null
     */
    public function getActualStartMark()
    {
        return $this->actualStartMark;
    }

    /**
     * Set actualStartMark value.
     *
     * @param \Capture\StructType\TimeType $actualStartMark
     *
     * @return \Capture\StructType\StartProcessByServiceDefinedTimeType
     */
    public function setActualStartMark(\Capture\StructType\TimeType $actualStartMark = null)
    {
        $this->actualStartMark = $actualStartMark;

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
     * @return \Capture\StructType\StartProcessByServiceDefinedTimeType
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
