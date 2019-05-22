<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for alternative StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Alternative extends AbstractStructBase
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
     * The typeLabel.
     *
     * @var string
     */
    public $typeLabel;
    /**
     * The typeDefinition.
     *
     * @var string
     */
    public $typeDefinition;
    /**
     * The typeLink.
     *
     * @var string
     */
    public $typeLink;
    /**
     * The typeLanguage.
     *
     * @var string
     */
    public $typeLanguage;

    /**
     * Constructor method for alternative.
     *
     * @uses Alternative::setStartYear()
     * @uses Alternative::setStartDate()
     * @uses Alternative::setStartTime()
     * @uses Alternative::setEndYear()
     * @uses Alternative::setEndDate()
     * @uses Alternative::setEndTime()
     * @uses Alternative::setPeriod()
     * @uses Alternative::setTypeLabel()
     * @uses Alternative::setTypeDefinition()
     * @uses Alternative::setTypeLink()
     * @uses Alternative::setTypeLanguage()
     *
     * @param string $startYear
     * @param string $startDate
     * @param string $startTime
     * @param string $endYear
     * @param string $endDate
     * @param string $endTime
     * @param string $period
     * @param string $typeLabel
     * @param string $typeDefinition
     * @param string $typeLink
     * @param string $typeLanguage
     */
    public function __construct($startYear = null, $startDate = null, $startTime = null, $endYear = null, $endDate = null, $endTime = null, $period = null, $typeLabel = null, $typeDefinition = null, $typeLink = null, $typeLanguage = null)
    {
        $this
            ->setStartYear($startYear)
            ->setStartDate($startDate)
            ->setStartTime($startTime)
            ->setEndYear($endYear)
            ->setEndDate($endDate)
            ->setEndTime($endTime)
            ->setPeriod($period)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink)
            ->setTypeLanguage($typeLanguage);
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
     * @return \Capture\StructType\Alternative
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
     * @return \Capture\StructType\Alternative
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
     * @return \Capture\StructType\Alternative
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
     * @return \Capture\StructType\Alternative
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
     * @return \Capture\StructType\Alternative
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
     * @return \Capture\StructType\Alternative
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
     * @return \Capture\StructType\Alternative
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
     * Get typeLabel value.
     *
     * @return string|null
     */
    public function getTypeLabel()
    {
        return $this->typeLabel;
    }

    /**
     * Set typeLabel value.
     *
     * @param string $typeLabel
     *
     * @return \Capture\StructType\Alternative
     */
    public function setTypeLabel($typeLabel = null)
    {
        // validation for constraint: string
        if (!is_null($typeLabel) && !is_string($typeLabel)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLabel)), __LINE__);
        }
        $this->typeLabel = $typeLabel;

        return $this;
    }

    /**
     * Get typeDefinition value.
     *
     * @return string|null
     */
    public function getTypeDefinition()
    {
        return $this->typeDefinition;
    }

    /**
     * Set typeDefinition value.
     *
     * @param string $typeDefinition
     *
     * @return \Capture\StructType\Alternative
     */
    public function setTypeDefinition($typeDefinition = null)
    {
        // validation for constraint: string
        if (!is_null($typeDefinition) && !is_string($typeDefinition)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeDefinition)), __LINE__);
        }
        $this->typeDefinition = $typeDefinition;

        return $this;
    }

    /**
     * Get typeLink value.
     *
     * @return string|null
     */
    public function getTypeLink()
    {
        return $this->typeLink;
    }

    /**
     * Set typeLink value.
     *
     * @param string $typeLink
     *
     * @return \Capture\StructType\Alternative
     */
    public function setTypeLink($typeLink = null)
    {
        // validation for constraint: string
        if (!is_null($typeLink) && !is_string($typeLink)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLink)), __LINE__);
        }
        $this->typeLink = $typeLink;

        return $this;
    }

    /**
     * Get typeLanguage value.
     *
     * @return string|null
     */
    public function getTypeLanguage()
    {
        return $this->typeLanguage;
    }

    /**
     * Set typeLanguage value.
     *
     * @param string $typeLanguage
     *
     * @return \Capture\StructType\Alternative
     */
    public function setTypeLanguage($typeLanguage = null)
    {
        // validation for constraint: string
        if (!is_null($typeLanguage) && !is_string($typeLanguage)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($typeLanguage)), __LINE__);
        }
        $this->typeLanguage = $typeLanguage;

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
     * @return \Capture\StructType\Alternative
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
