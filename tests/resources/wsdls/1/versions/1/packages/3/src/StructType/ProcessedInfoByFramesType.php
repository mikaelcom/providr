<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ProcessedInfoByFramesType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Statistics on number of frames processed.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ProcessedInfoByFramesType extends ProcessedInfoType
{
    /**
     * The processedFramesCount
     * Meta informations extracted from the WSDL
     * - documentation: The number of frames (for audiovisual content only) processed from the beginning of the job. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var int
     */
    public $processedFramesCount;

    /**
     * Constructor method for ProcessedInfoByFramesType.
     *
     * @uses ProcessedInfoByFramesType::setProcessedFramesCount()
     *
     * @param int $processedFramesCount
     */
    public function __construct($processedFramesCount = null)
    {
        $this
            ->setProcessedFramesCount($processedFramesCount);
    }

    /**
     * Get processedFramesCount value.
     *
     * @return int
     */
    public function getProcessedFramesCount()
    {
        return $this->processedFramesCount;
    }

    /**
     * Set processedFramesCount value.
     *
     * @param int $processedFramesCount
     *
     * @return \Capture\StructType\ProcessedInfoByFramesType
     */
    public function setProcessedFramesCount($processedFramesCount = null)
    {
        // validation for constraint: int
        if (!is_null($processedFramesCount) && !is_numeric($processedFramesCount)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($processedFramesCount)), __LINE__);
        }
        $this->processedFramesCount = $processedFramesCount;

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
     * @return \Capture\StructType\ProcessedInfoByFramesType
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
