<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CaptureRequestType StructType
 * Meta informations extracted from the WSDL
 * - documentation: A request to the capture media service to transform content from a source format to a target format.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptureRequestType extends AbstractStructBase
{
    /**
     * The captureJob
     * Meta informations extracted from the WSDL
     * - documentation: Set of the parameters that describe the output media format. | Mandatory | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\CaptureJobType
     */
    public $captureJob;

    /**
     * Constructor method for CaptureRequestType.
     *
     * @uses CaptureRequestType::setCaptureJob()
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
     * @return \Capture\StructType\CaptureRequestType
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
     * @return \Capture\StructType\CaptureRequestType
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
