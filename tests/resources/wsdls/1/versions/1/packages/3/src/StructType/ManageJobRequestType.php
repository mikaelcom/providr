<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ManageJobRequestType StructType
 * Meta informations extracted from the WSDL
 * - documentation: FIMS service common mechanism to manage jobs and update jobs properties, including job priority. The manage job request uses the jobCommand to set the intent of the command (acting on the job state).
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ManageJobRequestType extends AbstractStructBase
{
    /**
     * The jobID
     * Meta informations extracted from the WSDL
     * - documentation: Resource identifier of the job to be managed. | Mandatory | Not applicable | Unique identifiers that are based on SMPTE 2029, providing a generic representation for UUIDs, ULs and UMIDs. | Although empty IDs are permitted, these
     * should only be used for initial requests where the server is expected to create an identifier.
     * - maxOccurs: 1
     * - minOccurs: 1
     * - union: UUID | UMID | UL | EmptyID.
     *
     * @var string
     */
    public $jobID;
    /**
     * The jobCommand
     * Meta informations extracted from the WSDL
     * - documentation: Action to perform on the job. | Mandatory | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $jobCommand;
    /**
     * The priority
     * Meta informations extracted from the WSDL
     * - documentation: New priority for the job. | If the job command is set to "modifyPriority", this element shall be set to provide one of the allowed values (priority or profile). If the job command is set to any other value, this element shall not be
     * set. | Optional | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $priority;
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
     * Constructor method for ManageJobRequestType.
     *
     * @uses ManageJobRequestType::setJobID()
     * @uses ManageJobRequestType::setJobCommand()
     * @uses ManageJobRequestType::setPriority()
     * @uses ManageJobRequestType::setExtensionGroup()
     * @uses ManageJobRequestType::setExtensionAttributes()
     *
     * @param string                                  $jobID
     * @param string                                  $jobCommand
     * @param string                                  $priority
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct($jobID = null, $jobCommand = null, $priority = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setJobID($jobID)
            ->setJobCommand($jobCommand)
            ->setPriority($priority)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get jobID value.
     *
     * @return string
     */
    public function getJobID()
    {
        return $this->jobID;
    }

    /**
     * Set jobID value.
     *
     * @param string $jobID
     *
     * @return \Capture\StructType\ManageJobRequestType
     */
    public function setJobID($jobID = null)
    {
        // validation for constraint: string
        if (!is_null($jobID) && !is_string($jobID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($jobID)), __LINE__);
        }
        $this->jobID = $jobID;

        return $this;
    }

    /**
     * Get jobCommand value.
     *
     * @return string
     */
    public function getJobCommand()
    {
        return $this->jobCommand;
    }

    /**
     * Set jobCommand value.
     *
     * @uses \Capture\EnumType\JobCommandType::valueIsValid()
     * @uses \Capture\EnumType\JobCommandType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $jobCommand
     *
     * @return \Capture\StructType\ManageJobRequestType
     */
    public function setJobCommand($jobCommand = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\JobCommandType::valueIsValid($jobCommand)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $jobCommand, implode(', ', \Capture\EnumType\JobCommandType::getValidValues())), __LINE__);
        }
        $this->jobCommand = $jobCommand;

        return $this;
    }

    /**
     * Get priority value.
     *
     * @return string|null
     */
    public function getPriority()
    {
        return $this->priority;
    }

    /**
     * Set priority value.
     *
     * @uses \Capture\EnumType\PriorityType::valueIsValid()
     * @uses \Capture\EnumType\PriorityType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $priority
     *
     * @return \Capture\StructType\ManageJobRequestType
     */
    public function setPriority($priority = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\PriorityType::valueIsValid($priority)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $priority, implode(', ', \Capture\EnumType\PriorityType::getValidValues())), __LINE__);
        }
        $this->priority = $priority;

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
     * @return \Capture\StructType\ManageJobRequestType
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
     * @return \Capture\StructType\ManageJobRequestType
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
     * @return \Capture\StructType\ManageJobRequestType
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
