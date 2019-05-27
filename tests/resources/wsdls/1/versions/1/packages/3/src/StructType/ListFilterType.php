<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ListFilterType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Specifies a list of jobs to be retrieved. The list includes only jobs that fall in the period of time specified (if provided) and in the specified category (queued, active, completed, failed).
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ListFilterType extends AbstractStructBase
{
    /**
     * The includeQueued
     * Meta informations extracted from the WSDL
     * - documentation: A flag to indicate job or jobs in the queue. | Mandatory | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var bool
     */
    public $includeQueued;
    /**
     * The includeActive
     * Meta informations extracted from the WSDL
     * - documentation: A flag to indicate job or jobs in the 'Running', 'Paused' or 'Unknown' state. | Mandatory | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var bool
     */
    public $includeActive;
    /**
     * The includeFinished
     * Meta informations extracted from the WSDL
     * - documentation: A flag to indicate job or jobs in the 'Completed', 'Stopped' or 'Cleaned' state. | Mandatory | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var bool
     */
    public $includeFinished;
    /**
     * The includeFailed
     * Meta informations extracted from the WSDL
     * - documentation: A flag to indicate job or jobs in the 'Failed' state. | Mandatory | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var bool
     */
    public $includeFailed;
    /**
     * The fromDate
     * Meta informations extracted from the WSDL
     * - documentation: A 'from' date filter. If this element is not specified, the list includes jobs that started at any point in time (that still complies with the 'toDatte' field). | Jobs to be listed shall have started on or after the date specified in
     * this field. | Optional | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $fromDate;
    /**
     * The toDate
     * Meta informations extracted from the WSDL
     * - documentation: A 'to' date filter. If this element is not specified, the list includes jobs that started at any point in time (that still complies with the 'fromDatte' field). | Jobs to be listed shall have started on or before the date specified
     * in this field. | Optional | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $toDate;
    /**
     * The maxNumberResults
     * Meta informations extracted from the WSDL
     * - documentation: Maximum number of results to be listed. | Optional | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $maxNumberResults;

    /**
     * Constructor method for ListFilterType.
     *
     * @uses ListFilterType::setIncludeQueued()
     * @uses ListFilterType::setIncludeActive()
     * @uses ListFilterType::setIncludeFinished()
     * @uses ListFilterType::setIncludeFailed()
     * @uses ListFilterType::setFromDate()
     * @uses ListFilterType::setToDate()
     * @uses ListFilterType::setMaxNumberResults()
     *
     * @param bool   $includeQueued
     * @param bool   $includeActive
     * @param bool   $includeFinished
     * @param bool   $includeFailed
     * @param string $fromDate
     * @param string $toDate
     * @param int    $maxNumberResults
     */
    public function __construct($includeQueued = null, $includeActive = null, $includeFinished = null, $includeFailed = null, $fromDate = null, $toDate = null, $maxNumberResults = null)
    {
        $this
            ->setIncludeQueued($includeQueued)
            ->setIncludeActive($includeActive)
            ->setIncludeFinished($includeFinished)
            ->setIncludeFailed($includeFailed)
            ->setFromDate($fromDate)
            ->setToDate($toDate)
            ->setMaxNumberResults($maxNumberResults);
    }

    /**
     * Get includeQueued value.
     *
     * @return bool
     */
    public function getIncludeQueued()
    {
        return $this->includeQueued;
    }

    /**
     * Set includeQueued value.
     *
     * @param bool $includeQueued
     *
     * @return \Capture\StructType\ListFilterType
     */
    public function setIncludeQueued($includeQueued = null)
    {
        $this->includeQueued = $includeQueued;

        return $this;
    }

    /**
     * Get includeActive value.
     *
     * @return bool
     */
    public function getIncludeActive()
    {
        return $this->includeActive;
    }

    /**
     * Set includeActive value.
     *
     * @param bool $includeActive
     *
     * @return \Capture\StructType\ListFilterType
     */
    public function setIncludeActive($includeActive = null)
    {
        $this->includeActive = $includeActive;

        return $this;
    }

    /**
     * Get includeFinished value.
     *
     * @return bool
     */
    public function getIncludeFinished()
    {
        return $this->includeFinished;
    }

    /**
     * Set includeFinished value.
     *
     * @param bool $includeFinished
     *
     * @return \Capture\StructType\ListFilterType
     */
    public function setIncludeFinished($includeFinished = null)
    {
        $this->includeFinished = $includeFinished;

        return $this;
    }

    /**
     * Get includeFailed value.
     *
     * @return bool
     */
    public function getIncludeFailed()
    {
        return $this->includeFailed;
    }

    /**
     * Set includeFailed value.
     *
     * @param bool $includeFailed
     *
     * @return \Capture\StructType\ListFilterType
     */
    public function setIncludeFailed($includeFailed = null)
    {
        $this->includeFailed = $includeFailed;

        return $this;
    }

    /**
     * Get fromDate value.
     *
     * @return string|null
     */
    public function getFromDate()
    {
        return $this->fromDate;
    }

    /**
     * Set fromDate value.
     *
     * @param string $fromDate
     *
     * @return \Capture\StructType\ListFilterType
     */
    public function setFromDate($fromDate = null)
    {
        // validation for constraint: string
        if (!is_null($fromDate) && !is_string($fromDate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($fromDate)), __LINE__);
        }
        $this->fromDate = $fromDate;

        return $this;
    }

    /**
     * Get toDate value.
     *
     * @return string|null
     */
    public function getToDate()
    {
        return $this->toDate;
    }

    /**
     * Set toDate value.
     *
     * @param string $toDate
     *
     * @return \Capture\StructType\ListFilterType
     */
    public function setToDate($toDate = null)
    {
        // validation for constraint: string
        if (!is_null($toDate) && !is_string($toDate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($toDate)), __LINE__);
        }
        $this->toDate = $toDate;

        return $this;
    }

    /**
     * Get maxNumberResults value.
     *
     * @return int|null
     */
    public function getMaxNumberResults()
    {
        return $this->maxNumberResults;
    }

    /**
     * Set maxNumberResults value.
     *
     * @param int $maxNumberResults
     *
     * @return \Capture\StructType\ListFilterType
     */
    public function setMaxNumberResults($maxNumberResults = null)
    {
        // validation for constraint: int
        if (!is_null($maxNumberResults) && !is_numeric($maxNumberResults)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($maxNumberResults)), __LINE__);
        }
        $this->maxNumberResults = $maxNumberResults;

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
     * @return \Capture\StructType\ListFilterType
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
