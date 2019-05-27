<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for QueueType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Provides basic queue information, such as the status and length of the queue. | Required | Support or not the queue, queue depth, and supported queue commands.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueueType extends ResourceType
{
    /**
     * The status
     * Meta informations extracted from the WSDL
     * - documentation: Status information for the queue. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $status;
    /**
     * The statusDescription
     * Meta informations extracted from the WSDL
     * - documentation: An optional description for the status. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $statusDescription;
    /**
     * The length
     * Meta informations extracted from the WSDL
     * - documentation: Length of the queue, measured in the number of jobs currently in this queue. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $length;
    /**
     * The availability
     * Meta informations extracted from the WSDL
     * - documentation: Determines if the queue is currently available. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $availability;
    /**
     * The estimatedTotalCompletionDuration
     * Meta informations extracted from the WSDL
     * - documentation: Estimate of the time duration required for processing all jobs currently in the queue. | Required | Support or not | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $estimatedTotalCompletionDuration;
    /**
     * The jobs
     * Meta informations extracted from the WSDL
     * - documentation: Optional list of jobs currently in the queue. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\JobsType
     */
    public $jobs;

    /**
     * Constructor method for QueueType.
     *
     * @uses QueueType::setStatus()
     * @uses QueueType::setStatusDescription()
     * @uses QueueType::setLength()
     * @uses QueueType::setAvailability()
     * @uses QueueType::setEstimatedTotalCompletionDuration()
     * @uses QueueType::setJobs()
     *
     * @param string                       $status
     * @param string                       $statusDescription
     * @param int                          $length
     * @param bool                         $availability
     * @param string                       $estimatedTotalCompletionDuration
     * @param \Capture\StructType\JobsType $jobs
     */
    public function __construct($status = null, $statusDescription = null, $length = null, $availability = null, $estimatedTotalCompletionDuration = null, \Capture\StructType\JobsType $jobs = null)
    {
        $this
            ->setStatus($status)
            ->setStatusDescription($statusDescription)
            ->setLength($length)
            ->setAvailability($availability)
            ->setEstimatedTotalCompletionDuration($estimatedTotalCompletionDuration)
            ->setJobs($jobs);
    }

    /**
     * Get status value.
     *
     * @return string|null
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set status value.
     *
     * @uses \Capture\EnumType\QueueStatusType::valueIsValid()
     * @uses \Capture\EnumType\QueueStatusType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $status
     *
     * @return \Capture\StructType\QueueType
     */
    public function setStatus($status = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\QueueStatusType::valueIsValid($status)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $status, implode(', ', \Capture\EnumType\QueueStatusType::getValidValues())), __LINE__);
        }
        $this->status = $status;

        return $this;
    }

    /**
     * Get statusDescription value.
     *
     * @return string|null
     */
    public function getStatusDescription()
    {
        return $this->statusDescription;
    }

    /**
     * Set statusDescription value.
     *
     * @param string $statusDescription
     *
     * @return \Capture\StructType\QueueType
     */
    public function setStatusDescription($statusDescription = null)
    {
        // validation for constraint: string
        if (!is_null($statusDescription) && !is_string($statusDescription)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($statusDescription)), __LINE__);
        }
        $this->statusDescription = $statusDescription;

        return $this;
    }

    /**
     * Get length value.
     *
     * @return int|null
     */
    public function getLength()
    {
        return $this->length;
    }

    /**
     * Set length value.
     *
     * @param int $length
     *
     * @return \Capture\StructType\QueueType
     */
    public function setLength($length = null)
    {
        // validation for constraint: int
        if (!is_null($length) && !is_numeric($length)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($length)), __LINE__);
        }
        $this->length = $length;

        return $this;
    }

    /**
     * Get availability value.
     *
     * @return bool|null
     */
    public function getAvailability()
    {
        return $this->availability;
    }

    /**
     * Set availability value.
     *
     * @param bool $availability
     *
     * @return \Capture\StructType\QueueType
     */
    public function setAvailability($availability = null)
    {
        $this->availability = $availability;

        return $this;
    }

    /**
     * Get estimatedTotalCompletionDuration value.
     *
     * @return string|null
     */
    public function getEstimatedTotalCompletionDuration()
    {
        return $this->estimatedTotalCompletionDuration;
    }

    /**
     * Set estimatedTotalCompletionDuration value.
     *
     * @param string $estimatedTotalCompletionDuration
     *
     * @return \Capture\StructType\QueueType
     */
    public function setEstimatedTotalCompletionDuration($estimatedTotalCompletionDuration = null)
    {
        // validation for constraint: string
        if (!is_null($estimatedTotalCompletionDuration) && !is_string($estimatedTotalCompletionDuration)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($estimatedTotalCompletionDuration)), __LINE__);
        }
        $this->estimatedTotalCompletionDuration = $estimatedTotalCompletionDuration;

        return $this;
    }

    /**
     * Get jobs value.
     *
     * @return \Capture\StructType\JobsType|null
     */
    public function getJobs()
    {
        return $this->jobs;
    }

    /**
     * Set jobs value.
     *
     * @param \Capture\StructType\JobsType $jobs
     *
     * @return \Capture\StructType\QueueType
     */
    public function setJobs(\Capture\StructType\JobsType $jobs = null)
    {
        $this->jobs = $jobs;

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
     * @return \Capture\StructType\QueueType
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
