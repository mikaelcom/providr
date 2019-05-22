<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CaptureNotificationType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Notification of the successful completion of a capture job. | If one or more "notifyAt" elements are set for the associated capture job, then the service shall respond with a notification to the specified endpoints when the job
 * completes. (If notification is supported.).
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptureNotificationType extends AbstractStructBase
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
     * Constructor method for CaptureNotificationType.
     *
     * @uses CaptureNotificationType::setCaptureJob()
     *
     * @param \Capture\StructType\CaptureJobType $captureJob
     */
    public function __construct(\Capture\StructType\CaptureJobType $captureJob = null)
    {
        $this
            ->setCaptureJob($captureJob);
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
     * @return \Capture\StructType\CaptureNotificationType
     */
    public function setCaptureJob(\Capture\StructType\CaptureJobType $captureJob = null)
    {
        $this->captureJob = $captureJob;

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
     * @return \Capture\StructType\CaptureNotificationType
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
