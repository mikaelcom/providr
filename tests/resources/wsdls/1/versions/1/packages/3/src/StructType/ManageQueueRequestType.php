<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ManageQueueRequestType StructType
 * Meta informations extracted from the WSDL
 * - documentation: This type provides a mechanism to manage a queue, for example checking the status of the queue, stopping and starting the queue and locking the queue. The queue management request uses the queueCommand to set the intent of the
 * command (requesting status or acting on the queue state).
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ManageQueueRequestType extends AbstractStructBase
{
    /**
     * The queueCommand
     * Meta informations extracted from the WSDL
     * - documentation: This element specifies the intent of the command. Possible values for the command are listed in QueueCommandType. | Mandatory | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $queueCommand;
    /**
     * The queueID
     * Meta informations extracted from the WSDL
     * - documentation: Identifier for the queue, required for services with more than one queue. Note: FIMS 1.0 does not allow more than one queue per service. | Optional | Not applicable | Unique identifiers that are based on SMPTE 2029, providing a
     * generic representation for UUIDs, ULs and UMIDs. | Although empty IDs are permitted, these should only be used for initial requests where the server is expected to create an identifier.
     * - maxOccurs: 1
     * - minOccurs: 0
     * - union: UUID | UMID | UL | EmptyID.
     *
     * @var string
     */
    public $queueID;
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
     * - documentation: Extension point. | Optional | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionAttributes
     */
    public $ExtensionAttributes;

    /**
     * Constructor method for ManageQueueRequestType.
     *
     * @uses ManageQueueRequestType::setQueueCommand()
     * @uses ManageQueueRequestType::setQueueID()
     * @uses ManageQueueRequestType::setExtensionGroup()
     * @uses ManageQueueRequestType::setExtensionAttributes()
     *
     * @param string                                  $queueCommand
     * @param string                                  $queueID
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct($queueCommand = null, $queueID = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setQueueCommand($queueCommand)
            ->setQueueID($queueID)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get queueCommand value.
     *
     * @return string
     */
    public function getQueueCommand()
    {
        return $this->queueCommand;
    }

    /**
     * Set queueCommand value.
     *
     * @uses \Capture\EnumType\QueueCommandType::valueIsValid()
     * @uses \Capture\EnumType\QueueCommandType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $queueCommand
     *
     * @return \Capture\StructType\ManageQueueRequestType
     */
    public function setQueueCommand($queueCommand = null)
    {
        // validation for constraint: enumeration
        if (!\Capture\EnumType\QueueCommandType::valueIsValid($queueCommand)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $queueCommand, implode(', ', \Capture\EnumType\QueueCommandType::getValidValues())), __LINE__);
        }
        $this->queueCommand = $queueCommand;

        return $this;
    }

    /**
     * Get queueID value.
     *
     * @return string|null
     */
    public function getQueueID()
    {
        return $this->queueID;
    }

    /**
     * Set queueID value.
     *
     * @param string $queueID
     *
     * @return \Capture\StructType\ManageQueueRequestType
     */
    public function setQueueID($queueID = null)
    {
        // validation for constraint: string
        if (!is_null($queueID) && !is_string($queueID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($queueID)), __LINE__);
        }
        $this->queueID = $queueID;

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
     * @return \Capture\StructType\ManageQueueRequestType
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
     * @return \Capture\StructType\ManageQueueRequestType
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
     * @return \Capture\StructType\ManageQueueRequestType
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
