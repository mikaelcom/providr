<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CaptureJobType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Describes a capture job.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptureJobType extends JobType
{
    /**
     * The sourceID
     * Meta informations extracted from the WSDL
     * - documentation: The identification of the source. | Required | Configuration description included in the Service Description. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $sourceID;
    /**
     * The sourceType
     * Meta informations extracted from the WSDL
     * - documentation: Type of the source, specified by the source type enumeration (e.g. "controllable" such as a VTR or "uncontrolled" such as a feed). | If a service does not support the required feature type, it shall return either "Feature not
     * supported" error code (SVC_S00_0015), or "Operation requested is not currently supported by the service or the device" error code (SVC_S00_0003). | Required | Configuration description included in the Service Description. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $sourceType;
    /**
     * The profiles
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Profiles
     */
    public $profiles;
    /**
     * The startProcess
     * Meta informations extracted from the WSDL
     * - documentation: Specifies the system time at the start of the stream process. There are the following four types to specify the time parameter of startProcess, which could need to be frame accurate: - NoWait type: execute immediately; - Time type:
     * the time to start; - TimeMark type: the time at which the TimeMark embedded in essence such as a timecode is detected; - ServiceDefinedTime type: the time defined by a service. | A service which supports Time and/or TimeMark type shall declare this
     * in the Service Description | Required | Kinds of start process supported. | Mandatory | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\StartProcessType
     */
    public $startProcess;
    /**
     * The stopProcess
     * Meta informations extracted from the WSDL
     * - documentation: Specifies the process stop time. There are the following five types to specify the time parameter of stopProcess, which could need be to frame accurate: - OpenEnd type: the time at which a process stop command (manageJobRequest) is
     * received; - Time type: the time to stop; - TimeMark type: the time at which the TimeMark embedded in essence such as a timecode is detected; - Duration type: the time at which point the specified duration has elapsed since startProcess; -
     * ServiceDefinedTime type: the time defined by a service. | Required | Kinds of stop process supported. | Mandatory | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\StopProcessType
     */
    public $stopProcess;
    /**
     * The inPoint
     * Meta informations extracted from the WSDL
     * - documentation: "In" point of a controllable capture source, such as a VTR. | Required | Support or not. If supported, the kinds of SourceInPointType. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\SourceInPointType
     */
    public $inPoint;
    /**
     * The outPoint
     * Meta informations extracted from the WSDL
     * - documentation: "Out" point of the controllable capture source, such as VTR. | Required | Support or not. If supported, the kinds of SourceOutPointType. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\SourceOutPointType
     */
    public $outPoint;
    /**
     * The splitOnTCBreak
     * Meta informations extracted from the WSDL
     * - documentation: Whether the output is split into multiple essence files whenever there is a timecode discontinuity. Use the value "true" to specify that whenever a timecode discontinuity is found, the output is split into multiple essence files. Use
     * the value "false" to specify that even when a timecode discontinuity is found, the output is not split but is created as a single essence file. | Required | Support or not. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $splitOnTCBreak;

    /**
     * Constructor method for CaptureJobType.
     *
     * @uses CaptureJobType::setSourceID()
     * @uses CaptureJobType::setSourceType()
     * @uses CaptureJobType::setProfiles()
     * @uses CaptureJobType::setStartProcess()
     * @uses CaptureJobType::setStopProcess()
     * @uses CaptureJobType::setInPoint()
     * @uses CaptureJobType::setOutPoint()
     * @uses CaptureJobType::setSplitOnTCBreak()
     *
     * @param string                                 $sourceID
     * @param string                                 $sourceType
     * @param \Capture\StructType\Profiles           $profiles
     * @param \Capture\StructType\StartProcessType   $startProcess
     * @param \Capture\StructType\StopProcessType    $stopProcess
     * @param \Capture\StructType\SourceInPointType  $inPoint
     * @param \Capture\StructType\SourceOutPointType $outPoint
     * @param bool                                   $splitOnTCBreak
     */
    public function __construct($sourceID = null, $sourceType = null, \Capture\StructType\Profiles $profiles = null, \Capture\StructType\StartProcessType $startProcess = null, \Capture\StructType\StopProcessType $stopProcess = null, \Capture\StructType\SourceInPointType $inPoint = null, \Capture\StructType\SourceOutPointType $outPoint = null, $splitOnTCBreak = null)
    {
        $this
            ->setSourceID($sourceID)
            ->setSourceType($sourceType)
            ->setProfiles($profiles)
            ->setStartProcess($startProcess)
            ->setStopProcess($stopProcess)
            ->setInPoint($inPoint)
            ->setOutPoint($outPoint)
            ->setSplitOnTCBreak($splitOnTCBreak);
    }

    /**
     * Get sourceID value.
     *
     * @return string
     */
    public function getSourceID()
    {
        return $this->sourceID;
    }

    /**
     * Set sourceID value.
     *
     * @param string $sourceID
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function setSourceID($sourceID = null)
    {
        // validation for constraint: string
        if (!is_null($sourceID) && !is_string($sourceID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sourceID)), __LINE__);
        }
        $this->sourceID = $sourceID;

        return $this;
    }

    /**
     * Get sourceType value.
     *
     * @return string
     */
    public function getSourceType()
    {
        return $this->sourceType;
    }

    /**
     * Set sourceType value.
     *
     * @uses \Capture\EnumType\SourceType::valueIsValid()
     * @uses \Capture\EnumType\SourceType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $sourceType
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function setSourceType($sourceType = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\SourceType::valueIsValid($sourceType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $sourceType, implode(', ', \Capture\EnumType\SourceType::getValidValues())), __LINE__);
        }
        $this->sourceType = $sourceType;

        return $this;
    }

    /**
     * Get profiles value.
     *
     * @return \Capture\StructType\Profiles|null
     */
    public function getProfiles()
    {
        return $this->profiles;
    }

    /**
     * Set profiles value.
     *
     * @param \Capture\StructType\Profiles $profiles
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function setProfiles(\Capture\StructType\Profiles $profiles = null)
    {
        $this->profiles = $profiles;

        return $this;
    }

    /**
     * Get startProcess value.
     *
     * @return \Capture\StructType\StartProcessType|null
     */
    public function getStartProcess()
    {
        return $this->startProcess;
    }

    /**
     * Set startProcess value.
     *
     * @param \Capture\StructType\StartProcessType $startProcess
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function setStartProcess(\Capture\StructType\StartProcessType $startProcess = null)
    {
        $this->startProcess = $startProcess;

        return $this;
    }

    /**
     * Get stopProcess value.
     *
     * @return \Capture\StructType\StopProcessType|null
     */
    public function getStopProcess()
    {
        return $this->stopProcess;
    }

    /**
     * Set stopProcess value.
     *
     * @param \Capture\StructType\StopProcessType $stopProcess
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function setStopProcess(\Capture\StructType\StopProcessType $stopProcess = null)
    {
        $this->stopProcess = $stopProcess;

        return $this;
    }

    /**
     * Get inPoint value.
     *
     * @return \Capture\StructType\SourceInPointType|null
     */
    public function getInPoint()
    {
        return $this->inPoint;
    }

    /**
     * Set inPoint value.
     *
     * @param \Capture\StructType\SourceInPointType $inPoint
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function setInPoint(\Capture\StructType\SourceInPointType $inPoint = null)
    {
        $this->inPoint = $inPoint;

        return $this;
    }

    /**
     * Get outPoint value.
     *
     * @return \Capture\StructType\SourceOutPointType|null
     */
    public function getOutPoint()
    {
        return $this->outPoint;
    }

    /**
     * Set outPoint value.
     *
     * @param \Capture\StructType\SourceOutPointType $outPoint
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function setOutPoint(\Capture\StructType\SourceOutPointType $outPoint = null)
    {
        $this->outPoint = $outPoint;

        return $this;
    }

    /**
     * Get splitOnTCBreak value.
     *
     * @return bool|null
     */
    public function getSplitOnTCBreak()
    {
        return $this->splitOnTCBreak;
    }

    /**
     * Set splitOnTCBreak value.
     *
     * @param bool $splitOnTCBreak
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function setSplitOnTCBreak($splitOnTCBreak = null)
    {
        $this->splitOnTCBreak = $splitOnTCBreak;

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
     * @return \Capture\StructType\CaptureJobType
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
