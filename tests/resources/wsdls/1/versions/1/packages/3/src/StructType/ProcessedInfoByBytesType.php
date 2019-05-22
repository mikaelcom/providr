<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ProcessedInfoByBytesType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Statistics on number of bytes processed.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ProcessedInfoByBytesType extends ProcessedInfoType
{
    /**
     * The processedBytesCount
     * Meta informations extracted from the WSDL
     * - documentation: The number of bytes processed from the start of the job. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var int
     */
    public $processedBytesCount;

    /**
     * Constructor method for ProcessedInfoByBytesType.
     *
     * @uses ProcessedInfoByBytesType::setProcessedBytesCount()
     *
     * @param int $processedBytesCount
     */
    public function __construct($processedBytesCount = null)
    {
        $this
            ->setProcessedBytesCount($processedBytesCount);
    }

    /**
     * Get processedBytesCount value.
     *
     * @return int
     */
    public function getProcessedBytesCount()
    {
        return $this->processedBytesCount;
    }

    /**
     * Set processedBytesCount value.
     *
     * @param int $processedBytesCount
     *
     * @return \Capture\StructType\ProcessedInfoByBytesType
     */
    public function setProcessedBytesCount($processedBytesCount = null)
    {
        // validation for constraint: int
        if (!is_null($processedBytesCount) && !is_numeric($processedBytesCount)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($processedBytesCount)), __LINE__);
        }
        $this->processedBytesCount = $processedBytesCount;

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
     * @return \Capture\StructType\ProcessedInfoByBytesType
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
