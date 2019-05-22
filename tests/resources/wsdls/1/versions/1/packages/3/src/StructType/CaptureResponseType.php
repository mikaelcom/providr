<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CaptureResponseType StructType
 * Meta informations extracted from the WSDL
 * - documentation: A response to a capture media service request for content capture from a feed source to a target format.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptureResponseType extends AbstractStructBase
{
    /**
     * The captureJob
     * Meta informations extracted from the WSDL
     * - documentation: A response to a capture media service request for content capture from a feed source to a target format. | Not applicable | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\CaptureJobType
     */
    public $captureJob;

    /**
     * Constructor method for CaptureResponseType.
     *
     * @uses CaptureResponseType::setCaptureJob()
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
     * @return \Capture\StructType\CaptureResponseType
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
     * @return \Capture\StructType\CaptureResponseType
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
