<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ManageQueueResponseType StructType
 * Meta informations extracted from the WSDL
 * - documentation: This type represents a response to a queue management request. It provides information such as the status and the length of queue. | Queue information such as the status and the length of queue. | Not applicable | Mandatory.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ManageQueueResponseType extends AbstractStructBase
{
    /**
     * The queue
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * - ref: bms:queue.
     *
     * @var \Capture\StructType\QueueType
     */
    public $queue;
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
     * - documentation: Extension point | Not applicable | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionAttributes
     */
    public $ExtensionAttributes;

    /**
     * Constructor method for ManageQueueResponseType.
     *
     * @uses ManageQueueResponseType::setQueue()
     * @uses ManageQueueResponseType::setExtensionGroup()
     * @uses ManageQueueResponseType::setExtensionAttributes()
     *
     * @param \Capture\StructType\QueueType           $queue
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct(\Capture\StructType\QueueType $queue = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setQueue($queue)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get queue value.
     *
     * @return \Capture\StructType\QueueType
     */
    public function getQueue()
    {
        return $this->queue;
    }

    /**
     * Set queue value.
     *
     * @param \Capture\StructType\QueueType $queue
     *
     * @return \Capture\StructType\ManageQueueResponseType
     */
    public function setQueue(\Capture\StructType\QueueType $queue = null)
    {
        $this->queue = $queue;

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
     * @return \Capture\StructType\ManageQueueResponseType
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
     * @return \Capture\StructType\ManageQueueResponseType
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
     * @return \Capture\StructType\ManageQueueResponseType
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
