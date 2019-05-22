<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ManageJobResponseType StructType
 * Meta informations extracted from the WSDL
 * - documentation: This type provides job status as a response to a job management request (e.g. pausing a job). | Job status as a response to a job management request. | Not applicable | Mandatory.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ManageJobResponseType extends AbstractStructBase
{
    /**
     * The job
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * - ref: bms:job.
     *
     * @var \Capture\StructType\JobType
     */
    public $job;
    /**
     * The ExtensionGroup
     * Meta informations extracted from the WSDL
     * - documentation: Extension point | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionGroup
     */
    public $ExtensionGroup;
    /**
     * The ExtensionAttributes
     * Meta informations extracted from the WSDL
     * - documentation: Extension point | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionAttributes
     */
    public $ExtensionAttributes;

    /**
     * Constructor method for ManageJobResponseType.
     *
     * @uses ManageJobResponseType::setJob()
     * @uses ManageJobResponseType::setExtensionGroup()
     * @uses ManageJobResponseType::setExtensionAttributes()
     *
     * @param \Capture\StructType\JobType             $job
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct(\Capture\StructType\JobType $job = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setJob($job)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get job value.
     *
     * @return \Capture\StructType\JobType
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
     * @return \Capture\StructType\ManageJobResponseType
     */
    public function setJob(\Capture\StructType\JobType $job = null)
    {
        $this->job = $job;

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
     * @return \Capture\StructType\ManageJobResponseType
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
     * @return \Capture\StructType\ManageJobResponseType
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
     * @return \Capture\StructType\ManageJobResponseType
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
