<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for JobsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class JobsType extends AbstractStructBase
{
    /**
     * The job
     * Meta informations extracted from the WSDL
     * - ref: bms:job.
     *
     * @var \Capture\StructType\JobType
     */
    public $job;

    /**
     * Constructor method for JobsType.
     *
     * @uses JobsType::setJob()
     *
     * @param \Capture\StructType\JobType $job
     */
    public function __construct(\Capture\StructType\JobType $job = null)
    {
        $this
            ->setJob($job);
    }

    /**
     * Get job value.
     *
     * @return \Capture\StructType\JobType|null
     */
    public function getJob()
    {
        return $this->job;
    }

    /**
     * Set job value.
     *
     * @param \Capture\StructType\JobType $job
     *
     * @return \Capture\StructType\JobsType
     */
    public function setJob(\Capture\StructType\JobType $job = null)
    {
        $this->job = $job;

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
     * @return \Capture\StructType\JobsType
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
