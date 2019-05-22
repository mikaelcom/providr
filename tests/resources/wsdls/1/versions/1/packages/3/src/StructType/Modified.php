<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for modified StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Modified extends AbstractStructBase
{
    /**
     * The startYear.
     *
     * @var string
     */
    public $startYear;
    /**
     * The startDate.
     *
     * @var string
     */
    public $startDate;
    /**
     * The startTime.
     *
     * @var string
     */
    public $startTime;
    /**
     * The endYear.
     *
     * @var string
     */
    public $endYear;
    /**
     * The endDate.
     *
     * @var string
     */
    public $endDate;
    /**
     * The endTime.
     *
     * @var string
     */
    public $endTime;
    /**
     * The period.
     *
     * @var string
     */
    public $period;

    /**
     * Constructor method for modified.
     *
     * @uses Modified::setStartYear()
     * @uses Modified::setStartDate()
     * @uses Modified::setStartTime()
     * @uses Modified::setEndYear()
     * @uses Modified::setEndDate()
     * @uses Modified::setEndTime()
     * @uses Modified::setPeriod()
     *
     * @param string $startYear
     * @param string $startDate
     * @param string $startTime
     * @param string $endYear
     * @param string $endDate
     * @param string $endTime
     * @param string $period
     */
    public function __construct($startYear = null, $startDate = null, $startTime = null, $endYear = null, $endDate = null, $endTime = null, $period = null)
    {
        $this
            ->setStartYear($startYear)
            ->setStartDate($startDate)
            ->setStartTime($startTime)
            ->setEndYear($endYear)
            ->setEndDate($endDate)
            ->setEndTime($endTime)
            ->setPeriod($period);
    }

    /**
     * Get startYear value.
     *
     * @return string|null
     */
    public function getStartYear()
    {
        return $this->startYear;
    }

    /**
     * Set startYear value.
     *
     * @param string $startYear
     *
     * @return \Capture\StructType\Modified
     */
    public function setStartYear($startYear = null)
    {
        // validation for constraint: string
        if (!is_null($startYear) && !is_string($startYear)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($startYear)), __LINE__);
        }
        $this->startYear = $startYear;

        return $this;
    }

    /**
     * Get startDate value.
     *
     * @return string|null
     */
    public function getStartDate()
    {
        return $this->startDate;
    }

    /**
     * Set startDate value.
     *
     * @param string $startDate
     *
     * @return \Capture\StructType\Modified
     */
    public function setStartDate($startDate = null)
    {
        // validation for constraint: string
        if (!is_null($startDate) && !is_string($startDate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($startDate)), __LINE__);
        }
        $this->startDate = $startDate;

        return $this;
    }

    /**
     * Get startTime value.
     *
     * @return string|null
     */
    public function getStartTime()
    {
        return $this->startTime;
    }

    /**
     * Set startTime value.
     *
     * @param string $startTime
     *
     * @return \Capture\StructType\Modified
     */
    public function setStartTime($startTime = null)
    {
        // validation for constraint: string
        if (!is_null($startTime) && !is_string($startTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($startTime)), __LINE__);
        }
        $this->startTime = $startTime;

        return $this;
    }

    /**
     * Get endYear value.
     *
     * @return string|null
     */
    public function getEndYear()
    {
        return $this->endYear;
    }

    /**
     * Set endYear value.
     *
     * @param string $endYear
     *
     * @return \Capture\StructType\Modified
     */
    public function setEndYear($endYear = null)
    {
        // validation for constraint: string
        if (!is_null($endYear) && !is_string($endYear)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($endYear)), __LINE__);
        }
        $this->endYear = $endYear;

        return $this;
    }

    /**
     * Get endDate value.
     *
     * @return string|null
     */
    public function getEndDate()
    {
        return $this->endDate;
    }

    /**
     * Set endDate value.
     *
     * @param string $endDate
     *
     * @return \Capture\StructType\Modified
     */
    public function setEndDate($endDate = null)
    {
        // validation for constraint: string
        if (!is_null($endDate) && !is_string($endDate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($endDate)), __LINE__);
        }
        $this->endDate = $endDate;

        return $this;
    }

    /**
     * Get endTime value.
     *
     * @return string|null
     */
    public function getEndTime()
    {
        return $this->endTime;
    }

    /**
     * Set endTime value.
     *
     * @param string $endTime
     *
     * @return \Capture\StructType\Modified
     */
    public function setEndTime($endTime = null)
    {
        // validation for constraint: string
        if (!is_null($endTime) && !is_string($endTime)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($endTime)), __LINE__);
        }
        $this->endTime = $endTime;

        return $this;
    }

    /**
     * Get period value.
     *
     * @return string|null
     */
    public function getPeriod()
    {
        return $this->period;
    }

    /**
     * Set period value.
     *
     * @param string $period
     *
     * @return \Capture\StructType\Modified
     */
    public function setPeriod($period = null)
    {
        // validation for constraint: string
        if (!is_null($period) && !is_string($period)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($period)), __LINE__);
        }
        $this->period = $period;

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
     * @return \Capture\StructType\Modified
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
