<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CaptureFaultNotificationType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Fault notification for the capture service, including the related capture job and the fault code. | If one or more "notifyAt" elements are set for the capture job and a failure occurs during the job execution, then the service shall
 * respond with a capture fault notification to the endpoint specified by 'faultTo'.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptureFaultNotificationType extends AbstractStructBase
{
    /**
     * The captureJob
     * Meta informations extracted from the WSDL
     * - documentation: Describes a capture job. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\CaptureJobType
     */
    public $captureJob;
    /**
     * The fault
     * Meta informations extracted from the WSDL
     * - documentation: Fault information. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\CaptureFaultType
     */
    public $fault;

    /**
     * Constructor method for CaptureFaultNotificationType.
     *
     * @uses CaptureFaultNotificationType::setCaptureJob()
     * @uses CaptureFaultNotificationType::setFault()
     *
     * @param \Capture\StructType\CaptureJobType   $captureJob
     * @param \Capture\StructType\CaptureFaultType $fault
     */
    public function __construct(\Capture\StructType\CaptureJobType $captureJob = null, \Capture\StructType\CaptureFaultType $fault = null)
    {
        $this
            ->setCaptureJob($captureJob)
            ->setFault($fault);
    }

    /**
     * Get captureJob value.
     *
     * @return \Capture\StructType\CaptureJobType
     */
    public function getCaptureJob()
    {
        return $this->captureJob;
    }

    /**
     * Set captureJob value.
     *
     * @param \Capture\StructType\CaptureJobType $captureJob
     *
     * @return \Capture\StructType\CaptureFaultNotificationType
     */
    public function setCaptureJob(\Capture\StructType\CaptureJobType $captureJob = null)
    {
        $this->captureJob = $captureJob;

        return $this;
    }

    /**
     * Get fault value.
     *
     * @return \Capture\StructType\CaptureFaultType
     */
    public function getFault()
    {
        return $this->fault;
    }

    /**
     * Set fault value.
     *
     * @param \Capture\StructType\CaptureFaultType $fault
     *
     * @return \Capture\StructType\CaptureFaultNotificationType
     */
    public function setFault(\Capture\StructType\CaptureFaultType $fault = null)
    {
        $this->fault = $fault;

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
     * @return \Capture\StructType\CaptureFaultNotificationType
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
