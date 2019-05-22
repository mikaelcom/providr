<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for JobType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Describes a job, which is extended in each service schema. | Required | Supported job commands.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class JobType extends ResourceType
{
    /**
     * The status
     * Meta informations extracted from the WSDL
     * - documentation: The current status of the job (e.g. running, completed), enumerated in JobStatusType. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $status;
    /**
     * The statusDescription
     * Meta informations extracted from the WSDL
     * - documentation: Optional description for job status. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $statusDescription;
    /**
     * The serviceProviderJobID
     * Meta informations extracted from the WSDL
     * - documentation: Service-provided local job identifier, such as a job identifier provided locally by an application. | If the service provider generates its own local job identifier associated with a job request, this field may be set. Otherwise, the
     * service provider may use the supplied resource identifier. | Required | Support or not. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $serviceProviderJobID;
    /**
     * The queueReference
     * Meta informations extracted from the WSDL
     * - documentation: The queue that has master control over execution of this job. As a FIMS-compliant device is not required to support queues, this element is optional. | The property shall be used as a reference to a queue containing the resource ID
     * of the queue. | Required | Support or not. | Not applicable. | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\QueueType
     */
    public $queueReference;
    /**
     * The tasks
     * Meta informations extracted from the WSDL
     * - documentation: A list of sub-tasks that consists of related jobs running in parallel. For information only in FIMS 1.0. Whether the sub-tasks are running in parallel or sequence to one another is not recorded in this model. | Required | Support or
     * not. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\JobsType
     */
    public $tasks;
    /**
     * The operationName
     * Meta informations extracted from the WSDL
     * - documentation: Descriptive name of the operation associated with this job. | Required | Support or not. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $operationName;
    /**
     * The bmObjects
     * Meta informations extracted from the WSDL
     * - documentation: Business media objects produced or consumed by the job. For some services, such as a capture service, no BMObjects are consumed. However, the job will include a BMObject on completion. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\BMObjectsType
     */
    public $bmObjects;
    /**
     * The priority
     * Meta informations extracted from the WSDL
     * - documentation: The priority for the job (e.g. "immediate", "high"...) enumerated in PriorityType. Where supported, job priorities describe the relative priority of a job in the owning queue. | The priority shall be included where the job is being
     * managed as part of a queue. | Required | Support or not. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $priority;
    /**
     * The startJob
     * Meta informations extracted from the WSDL
     * - documentation: Parameter used to indicate that the job shall be initiated no earlier then the specified time. | A service shall support at least the NoWait type. | Required | Support or not and supported StartJob types | Mandatory | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\StartJobType
     */
    public $startJob;
    /**
     * The finishBefore
     * Meta informations extracted from the WSDL
     * - documentation: Specifies the time by which the job shall have been completed. This element also specifies the deadline for job execution. For example, in the case of specifying "TimeMark" type in the "stopProcess", it can be used as a timeout time.
     * | When "finishBefore" is exceeded before the job is completed, the service shall notify "deadline passed" to the orchestration system. If the service cannot accommodate the time constraint, the service shall notify "time constraints in request cannot
     * be met" to the orchestration system. Even if a service does not itself support the function to control the job completion time, an orchestration system should specify "finishBefore" as a deadline. | Required | Support or not | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $finishBefore;
    /**
     * The estimatedCompletionDuration
     * Meta informations extracted from the WSDL
     * - documentation: Before the job has started, an estimate for the expected total duration of the job. Once the job has started, it provides an estimation of time remaining until the end of the job. | Required | Support or not. | Not applicable |
     * Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $estimatedCompletionDuration;
    /**
     * The currentQueuePosition
     * Meta informations extracted from the WSDL
     * - documentation: The position of the job in the queue. | The current queue position shall be included where the job is being managed as part of a queue. | Required | Support or not. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $currentQueuePosition;
    /**
     * The jobStartedTime
     * Meta informations extracted from the WSDL
     * - documentation: The date and time this job started. | Required | Support or not | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $jobStartedTime;
    /**
     * The jobElapsedTime
     * Meta informations extracted from the WSDL
     * - documentation: The time elapsed since the job started. | Required | Support or not | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $jobElapsedTime;
    /**
     * The jobCompletedTime
     * Meta informations extracted from the WSDL
     * - documentation: The time and date that the job completed. | Required | Support or not | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $jobCompletedTime;
    /**
     * The processed
     * Meta informations extracted from the WSDL
     * - documentation: Provides statistics on number of bytes or frames processed. Note that a time-based percentage value to completion is not directly provided, but can be calculated if the service provides the "estimatedCompletionDuration". The
     * time-based percentage is a ratio between "jobElapsedTime" and "estimatedCompletionDuration". | Required | Support or not and which kind of processed information is provided. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ProcessedInfoType
     */
    public $processed;

    /**
     * Constructor method for JobType.
     *
     * @uses JobType::setStatus()
     * @uses JobType::setStatusDescription()
     * @uses JobType::setServiceProviderJobID()
     * @uses JobType::setQueueReference()
     * @uses JobType::setTasks()
     * @uses JobType::setOperationName()
     * @uses JobType::setBmObjects()
     * @uses JobType::setPriority()
     * @uses JobType::setStartJob()
     * @uses JobType::setFinishBefore()
     * @uses JobType::setEstimatedCompletionDuration()
     * @uses JobType::setCurrentQueuePosition()
     * @uses JobType::setJobStartedTime()
     * @uses JobType::setJobElapsedTime()
     * @uses JobType::setJobCompletedTime()
     * @uses JobType::setProcessed()
     *
     * @param string                                $status
     * @param string                                $statusDescription
     * @param string                                $serviceProviderJobID
     * @param \Capture\StructType\QueueType         $queueReference
     * @param \Capture\StructType\JobsType          $tasks
     * @param string                                $operationName
     * @param \Capture\StructType\BMObjectsType     $bmObjects
     * @param string                                $priority
     * @param \Capture\StructType\StartJobType      $startJob
     * @param string                                $finishBefore
     * @param string                                $estimatedCompletionDuration
     * @param int                                   $currentQueuePosition
     * @param string                                $jobStartedTime
     * @param string                                $jobElapsedTime
     * @param string                                $jobCompletedTime
     * @param \Capture\StructType\ProcessedInfoType $processed
     */
    public function __construct($status = null, $statusDescription = null, $serviceProviderJobID = null, \Capture\StructType\QueueType $queueReference = null, \Capture\StructType\JobsType $tasks = null, $operationName = null, \Capture\StructType\BMObjectsType $bmObjects = null, $priority = null, \Capture\StructType\StartJobType $startJob = null, $finishBefore = null, $estimatedCompletionDuration = null, $currentQueuePosition = null, $jobStartedTime = null, $jobElapsedTime = null, $jobCompletedTime = null, \Capture\StructType\ProcessedInfoType $processed = null)
    {
        $this
            ->setStatus($status)
            ->setStatusDescription($statusDescription)
            ->setServiceProviderJobID($serviceProviderJobID)
            ->setQueueReference($queueReference)
            ->setTasks($tasks)
            ->setOperationName($operationName)
            ->setBmObjects($bmObjects)
            ->setPriority($priority)
            ->setStartJob($startJob)
            ->setFinishBefore($finishBefore)
            ->setEstimatedCompletionDuration($estimatedCompletionDuration)
            ->setCurrentQueuePosition($currentQueuePosition)
            ->setJobStartedTime($jobStartedTime)
            ->setJobElapsedTime($jobElapsedTime)
            ->setJobCompletedTime($jobCompletedTime)
            ->setProcessed($processed);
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
     * @uses \Capture\EnumType\JobStatusType::valueIsValid()
     * @uses \Capture\EnumType\JobStatusType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $status
     *
     * @return \Capture\StructType\JobType
     */
    public function setStatus($status = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\JobStatusType::valueIsValid($status)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $status, implode(', ', \Capture\EnumType\JobStatusType::getValidValues())), __LINE__);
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
     * @return \Capture\StructType\JobType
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
     * Get serviceProviderJobID value.
     *
     * @return string|null
     */
    public function getServiceProviderJobID()
    {
        return $this->serviceProviderJobID;
    }

    /**
     * Set serviceProviderJobID value.
     *
     * @param string $serviceProviderJobID
     *
     * @return \Capture\StructType\JobType
     */
    public function setServiceProviderJobID($serviceProviderJobID = null)
    {
        // validation for constraint: string
        if (!is_null($serviceProviderJobID) && !is_string($serviceProviderJobID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($serviceProviderJobID)), __LINE__);
        }
        $this->serviceProviderJobID = $serviceProviderJobID;

        return $this;
    }

    /**
     * Get queueReference value.
     *
     * @return \Capture\StructType\QueueType|null
     */
    public function getQueueReference()
    {
        return $this->queueReference;
    }

    /**
     * Set queueReference value.
     *
     * @param \Capture\StructType\QueueType $queueReference
     *
     * @return \Capture\StructType\JobType
     */
    public function setQueueReference(\Capture\StructType\QueueType $queueReference = null)
    {
        $this->queueReference = $queueReference;

        return $this;
    }

    /**
     * Get tasks value.
     *
     * @return \Capture\StructType\JobsType|null
     */
    public function getTasks()
    {
        return $this->tasks;
    }

    /**
     * Set tasks value.
     *
     * @param \Capture\StructType\JobsType $tasks
     *
     * @return \Capture\StructType\JobType
     */
    public function setTasks(\Capture\StructType\JobsType $tasks = null)
    {
        $this->tasks = $tasks;

        return $this;
    }

    /**
     * Get operationName value.
     *
     * @return string|null
     */
    public function getOperationName()
    {
        return $this->operationName;
    }

    /**
     * Set operationName value.
     *
     * @param string $operationName
     *
     * @return \Capture\StructType\JobType
     */
    public function setOperationName($operationName = null)
    {
        // validation for constraint: string
        if (!is_null($operationName) && !is_string($operationName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($operationName)), __LINE__);
        }
        $this->operationName = $operationName;

        return $this;
    }

    /**
     * Get bmObjects value.
     *
     * @return \Capture\StructType\BMObjectsType|null
     */
    public function getBmObjects()
    {
        return $this->bmObjects;
    }

    /**
     * Set bmObjects value.
     *
     * @param \Capture\StructType\BMObjectsType $bmObjects
     *
     * @return \Capture\StructType\JobType
     */
    public function setBmObjects(\Capture\StructType\BMObjectsType $bmObjects = null)
    {
        $this->bmObjects = $bmObjects;

        return $this;
    }

    /**
     * Get priority value.
     *
     * @return string|null
     */
    public function getPriority()
    {
        return $this->priority;
    }

    /**
     * Set priority value.
     *
     * @uses \Capture\EnumType\PriorityType::valueIsValid()
     * @uses \Capture\EnumType\PriorityType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $priority
     *
     * @return \Capture\StructType\JobType
     */
    public function setPriority($priority = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\PriorityType::valueIsValid($priority)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $priority, implode(', ', \Capture\EnumType\PriorityType::getValidValues())), __LINE__);
        }
        $this->priority = $priority;

        return $this;
    }

    /**
     * Get startJob value.
     *
     * @return \Capture\StructType\StartJobType|null
     */
    public function getStartJob()
    {
        return $this->startJob;
    }

    /**
     * Set startJob value.
     *
     * @param \Capture\StructType\StartJobType $startJob
     *
     * @return \Capture\StructType\JobType
     */
    public function setStartJob(\Capture\StructType\StartJobType $startJob = null)
    {
        $this->startJob = $startJob;

        return $this;
    }

    /**
     * Get finishBefore value.
     *
     * @return string|null
     */
    public function getFinishBefore()
    {
        return $this->finishBefore;
    }

    /**
     * Set finishBefore value.
     *
     * @param string $finishBefore
     *
     * @return \Capture\StructType\JobType
     */
    public function setFinishBefore($finishBefore = null)
    {
        // validation for constraint: string
        if (!is_null($finishBefore) && !is_string($finishBefore)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($finishBefore)), __LINE__);
        }
        $this->finishBefore = $finishBefore;

        return $this;
    }

    /**
     * Get estimatedCompletionDuration value.
     *
     * @return string|null
     */
    public function getEstimatedCompletionDuration()
    {
        return $this->estimatedCompletionDuration;
    }

    /**
     * Set estimatedCompletionDuration value.
     *
     * @param string $estimatedCompletionDuration
     *
     * @return \Capture\StructType\JobType
     */
    public function setEstimatedCompletionDuration($estimatedCompletionDuration = null)
    {
        // validation for constraint: string
        if (!is_null($estimatedCompletionDuration) && !is_string($estimatedCompletionDuration)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($estimatedCompletionDuration)), __LINE__);
        }
        $this->estimatedCompletionDuration = $estimatedCompletionDuration;

        return $this;
    }

    /**
     * Get currentQueuePosition value.
     *
     * @return int|null
     */
    public function getCurrentQueuePosition()
    {
        return $this->currentQueuePosition;
    }

    /**
     * Set currentQueuePosition value.
     *
     * @param int $currentQueuePosition
     *
     * @return \Capture\StructType\JobType
     */
    public function setCurrentQueuePosition($currentQueuePosition = null)
    {
        // validation for constraint: int
        if (!is_null($currentQueuePosition) && !is_numeric($currentQueuePosition)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($currentQueuePosition)), __LINE__);
        }
        $this->currentQueuePosition = $currentQueuePosition;

        return $this;
    }

    /**
     * Get jobStartedTime value.
     *
     * @return string|null
     */
    public function getJobStartedTime()
    {
        return $this->jobStartedTime;
    }

    /**
     * Set jobStartedTime value.
     *
     * @param string $jobStartedTime
     *
     * @return \Capture\StructType\JobType
     */
    public function setJobStartedTime($jobStartedTime = null)
    {
        // validation for constraint: string
        if (!is_null($jobStartedTime) && !is_string($jobStartedTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($jobStartedTime)), __LINE__);
        }
        $this->jobStartedTime = $jobStartedTime;

        return $this;
    }

    /**
     * Get jobElapsedTime value.
     *
     * @return string|null
     */
    public function getJobElapsedTime()
    {
        return $this->jobElapsedTime;
    }

    /**
     * Set jobElapsedTime value.
     *
     * @param string $jobElapsedTime
     *
     * @return \Capture\StructType\JobType
     */
    public function setJobElapsedTime($jobElapsedTime = null)
    {
        // validation for constraint: string
        if (!is_null($jobElapsedTime) && !is_string($jobElapsedTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($jobElapsedTime)), __LINE__);
        }
        $this->jobElapsedTime = $jobElapsedTime;

        return $this;
    }

    /**
     * Get jobCompletedTime value.
     *
     * @return string|null
     */
    public function getJobCompletedTime()
    {
        return $this->jobCompletedTime;
    }

    /**
     * Set jobCompletedTime value.
     *
     * @param string $jobCompletedTime
     *
     * @return \Capture\StructType\JobType
     */
    public function setJobCompletedTime($jobCompletedTime = null)
    {
        // validation for constraint: string
        if (!is_null($jobCompletedTime) && !is_string($jobCompletedTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($jobCompletedTime)), __LINE__);
        }
        $this->jobCompletedTime = $jobCompletedTime;

        return $this;
    }

    /**
     * Get processed value.
     *
     * @return \Capture\StructType\ProcessedInfoType|null
     */
    public function getProcessed()
    {
        return $this->processed;
    }

    /**
     * Set processed value.
     *
     * @param \Capture\StructType\ProcessedInfoType $processed
     *
     * @return \Capture\StructType\JobType
     */
    public function setProcessed(\Capture\StructType\ProcessedInfoType $processed = null)
    {
        $this->processed = $processed;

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
     * @return \Capture\StructType\JobType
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
