<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ProcessedInfoType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Statistics on the amount of information processed so far. For example in terms of bytes or frames processed. | Required | The type of processed information provided.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class ProcessedInfoType extends AbstractStructBase
{
    /**
     * The percentageProcessedCompleted
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * - documentation: The percentage of job completed. The percentage can be based on one of two metrics: number of bytes processed, or number of frames processed (e.g. for transcoding video files). If the "processedBytesCount" metric is provided, then
     * the percentage is based on number of bytes processed. If the "processedFramesCount" metric is provided, then the percentage is based on the number of processed frames. | Mandatory | Mandatory
     * - maxInclusive: 100
     * - minInclusive: 0.
     *
     * @var int
     */
    public $percentageProcessedCompleted;

    /**
     * Constructor method for ProcessedInfoType.
     *
     * @uses ProcessedInfoType::setPercentageProcessedCompleted()
     *
     * @param int $percentageProcessedCompleted
     */
    public function __construct($percentageProcessedCompleted = null)
    {
        $this
            ->setPercentageProcessedCompleted($percentageProcessedCompleted);
    }

    /**
     * Get percentageProcessedCompleted value.
     *
     * @return int
     */
    public function getPercentageProcessedCompleted()
    {
        return $this->percentageProcessedCompleted;
    }

    /**
     * Set percentageProcessedCompleted value.
     *
     * @param int $percentageProcessedCompleted
     *
     * @return \Capture\StructType\ProcessedInfoType
     */
    public function setPercentageProcessedCompleted($percentageProcessedCompleted = null)
    {
        // validation for constraint: int
        if (!is_null($percentageProcessedCompleted) && !is_numeric($percentageProcessedCompleted)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($percentageProcessedCompleted)), __LINE__);
        }
        $this->percentageProcessedCompleted = $percentageProcessedCompleted;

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
     * @return \Capture\StructType\ProcessedInfoType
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
