<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for QueryJobResponseType StructType
 * Meta informations extracted from the WSDL
 * - documentation: This type provides a response to QueryJobRequestType. It contains a list of queryJobInfo elements. Furthermore, the response message provided by this type supports a polling interaction pattern for retrieving the status and the
 * response of an asynchronous job request.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueryJobResponseType extends AbstractStructBase
{
    /**
     * The jobs
     * Meta informations extracted from the WSDL
     * - documentation: List of jobs matching the query parameters. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\JobsType
     */
    public $jobs;
    /**
     * The notReportedResultsNumber
     * Meta informations extracted from the WSDL
     * - documentation: This optional element indicates the number of results that were not reported due to the restriction imposed by the maximum number of results specified in the request. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $notReportedResultsNumber;
    /**
     * The ExtensionGroup
     * Meta informations extracted from the WSDL
     * - documentation: Extension point. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionGroup
     */
    public $ExtensionGroup;
    /**
     * The ExtensionAttributes
     * Meta informations extracted from the WSDL
     * - documentation: Extension point. | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionAttributes
     */
    public $ExtensionAttributes;

    /**
     * Constructor method for QueryJobResponseType.
     *
     * @uses QueryJobResponseType::setJobs()
     * @uses QueryJobResponseType::setNotReportedResultsNumber()
     * @uses QueryJobResponseType::setExtensionGroup()
     * @uses QueryJobResponseType::setExtensionAttributes()
     *
     * @param \Capture\StructType\JobsType            $jobs
     * @param int                                     $notReportedResultsNumber
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct(\Capture\StructType\JobsType $jobs = null, $notReportedResultsNumber = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setJobs($jobs)
            ->setNotReportedResultsNumber($notReportedResultsNumber)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get jobs value.
     *
     * @return \Capture\StructType\JobsType|null
     */
    public function getJobs()
    {
        return $this->jobs;
    }

    /**
     * Set jobs value.
     *
     * @param \Capture\StructType\JobsType $jobs
     *
     * @return \Capture\StructType\QueryJobResponseType
     */
    public function setJobs(\Capture\StructType\JobsType $jobs = null)
    {
        $this->jobs = $jobs;

        return $this;
    }

    /**
     * Get notReportedResultsNumber value.
     *
     * @return int|null
     */
    public function getNotReportedResultsNumber()
    {
        return $this->notReportedResultsNumber;
    }

    /**
     * Set notReportedResultsNumber value.
     *
     * @param int $notReportedResultsNumber
     *
     * @return \Capture\StructType\QueryJobResponseType
     */
    public function setNotReportedResultsNumber($notReportedResultsNumber = null)
    {
        // validation for constraint: int
        if (!is_null($notReportedResultsNumber) && !is_numeric($notReportedResultsNumber)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($notReportedResultsNumber)), __LINE__);
        }
        $this->notReportedResultsNumber = $notReportedResultsNumber;

        return $this;
    }

    /**
     * Get ExtensionGroup value.
     *
     * @return \Capture\StructType\ExtensionGroup|null
     */
    public function getExtensionGroup()
    {
        return $this->ExtensionGroup;
    }

    /**
     * Set ExtensionGroup value.
     *
     * @param \Capture\StructType\ExtensionGroup $extensionGroup
     *
     * @return \Capture\StructType\QueryJobResponseType
     */
    public function setExtensionGroup(\Capture\StructType\ExtensionGroup $extensionGroup = null)
    {
        $this->ExtensionGroup = $extensionGroup;

        return $this;
    }

    /**
     * Get ExtensionAttributes value.
     *
     * @return \Capture\StructType\ExtensionAttributes|null
     */
    public function getExtensionAttributes()
    {
        return $this->ExtensionAttributes;
    }

    /**
     * Set ExtensionAttributes value.
     *
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     *
     * @return \Capture\StructType\QueryJobResponseType
     */
    public function setExtensionAttributes(\Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this->ExtensionAttributes = $extensionAttributes;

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
     * @return \Capture\StructType\QueryJobResponseType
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
