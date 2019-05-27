<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for QueryJobRequestType StructType
 * Meta informations extracted from the WSDL
 * - documentation: This is an abstract type to be extended to create types to request status of multiple identified jobs or to list the status of jobs that meet requirements specified by a filter object.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class QueryJobRequestType extends AbstractStructBase
{
    /**
     * The jobInfoSelection
     * Meta informations extracted from the WSDL
     * - documentation: Level of status details to be returned for the jobs. | Mandatory | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $jobInfoSelection;
    /**
     * The ExtensionGroup
     * Meta informations extracted from the WSDL
     * - documentation: Extension point. | Optional | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionGroup
     */
    public $ExtensionGroup;
    /**
     * The ExtensionAttributes
     * Meta informations extracted from the WSDL
     * - documentation: Extension point | Optional | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionAttributes
     */
    public $ExtensionAttributes;

    /**
     * Constructor method for QueryJobRequestType.
     *
     * @uses QueryJobRequestType::setJobInfoSelection()
     * @uses QueryJobRequestType::setExtensionGroup()
     * @uses QueryJobRequestType::setExtensionAttributes()
     *
     * @param string                                  $jobInfoSelection
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct($jobInfoSelection = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setJobInfoSelection($jobInfoSelection)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get jobInfoSelection value.
     *
     * @return string
     */
    public function getJobInfoSelection()
    {
        return $this->jobInfoSelection;
    }

    /**
     * Set jobInfoSelection value.
     *
     * @uses \Capture\EnumType\JobInfoSelectionType::valueIsValid()
     * @uses \Capture\EnumType\JobInfoSelectionType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $jobInfoSelection
     *
     * @return \Capture\StructType\QueryJobRequestType
     */
    public function setJobInfoSelection($jobInfoSelection = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\JobInfoSelectionType::valueIsValid($jobInfoSelection)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $jobInfoSelection, implode(', ', \Capture\EnumType\JobInfoSelectionType::getValidValues())), __LINE__);
        }
        $this->jobInfoSelection = $jobInfoSelection;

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
     * @return \Capture\StructType\QueryJobRequestType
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
     * @return \Capture\StructType\QueryJobRequestType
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
     * @return \Capture\StructType\QueryJobRequestType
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
