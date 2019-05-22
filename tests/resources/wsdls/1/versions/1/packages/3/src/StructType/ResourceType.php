<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ResourceType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Resources include queues, jobs, assets, descriptions, formats and profiles.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class ResourceType extends ResourceReferenceType
{
    /**
     * The resourceCreationDate
     * Meta informations extracted from the WSDL
     * - documentation: Date and time when this resource was created. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $resourceCreationDate;
    /**
     * The resourceModifiedDate
     * Meta informations extracted from the WSDL
     * - documentation: Date and time when this resource was last modified. Modification date of the resource should be updated when any of the values of the resource's properties are updated. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $resourceModifiedDate;
    /**
     * The notifyAt
     * Meta informations extracted from the WSDL
     * - documentation: Endpoints where a service can send back a notification for a job completed or failed. | A service shall support either notification or polling. If this element is set, the service shall send a notification to the address(es)
     * indicated in the "replyTo" field(s) for successful completion and shall send a notification to the address(es) indicated in the "faultTo" field(s) for failure. If this element is not set, the service shall not send notifications to the requester. |
     * Required | Support or not, including the maximum number of notification endpoints. | Optional | Not applicable
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\AsyncEndpointType
     */
    public $notifyAt;
    /**
     * The ExtensionGroup
     * Meta informations extracted from the WSDL
     * - documentation: Extension point.
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionGroup
     */
    public $ExtensionGroup;
    /**
     * The ExtensionAttributes
     * Meta informations extracted from the WSDL
     * - documentation: Extension point.
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ExtensionAttributes
     */
    public $ExtensionAttributes;

    /**
     * Constructor method for ResourceType.
     *
     * @uses ResourceType::setResourceCreationDate()
     * @uses ResourceType::setResourceModifiedDate()
     * @uses ResourceType::setNotifyAt()
     * @uses ResourceType::setExtensionGroup()
     * @uses ResourceType::setExtensionAttributes()
     *
     * @param string                                  $resourceCreationDate
     * @param string                                  $resourceModifiedDate
     * @param \Capture\StructType\AsyncEndpointType   $notifyAt
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct($resourceCreationDate = null, $resourceModifiedDate = null, \Capture\StructType\AsyncEndpointType $notifyAt = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setResourceCreationDate($resourceCreationDate)
            ->setResourceModifiedDate($resourceModifiedDate)
            ->setNotifyAt($notifyAt)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get resourceCreationDate value.
     *
     * @return string|null
     */
    public function getResourceCreationDate()
    {
        return $this->resourceCreationDate;
    }

    /**
     * Set resourceCreationDate value.
     *
     * @param string $resourceCreationDate
     *
     * @return \Capture\StructType\ResourceType
     */
    public function setResourceCreationDate($resourceCreationDate = null)
    {
        // validation for constraint: string
        if (!is_null($resourceCreationDate) && !is_string($resourceCreationDate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($resourceCreationDate)), __LINE__);
        }
        $this->resourceCreationDate = $resourceCreationDate;

        return $this;
    }

    /**
     * Get resourceModifiedDate value.
     *
     * @return string|null
     */
    public function getResourceModifiedDate()
    {
        return $this->resourceModifiedDate;
    }

    /**
     * Set resourceModifiedDate value.
     *
     * @param string $resourceModifiedDate
     *
     * @return \Capture\StructType\ResourceType
     */
    public function setResourceModifiedDate($resourceModifiedDate = null)
    {
        // validation for constraint: string
        if (!is_null($resourceModifiedDate) && !is_string($resourceModifiedDate)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($resourceModifiedDate)), __LINE__);
        }
        $this->resourceModifiedDate = $resourceModifiedDate;

        return $this;
    }

    /**
     * Get notifyAt value.
     *
     * @return \Capture\StructType\AsyncEndpointType|null
     */
    public function getNotifyAt()
    {
        return $this->notifyAt;
    }

    /**
     * Set notifyAt value.
     *
     * @param \Capture\StructType\AsyncEndpointType $notifyAt
     *
     * @return \Capture\StructType\ResourceType
     */
    public function setNotifyAt(\Capture\StructType\AsyncEndpointType $notifyAt = null)
    {
        $this->notifyAt = $notifyAt;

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
     * @return \Capture\StructType\ResourceType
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
     * @return \Capture\StructType\ResourceType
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
     * @return \Capture\StructType\ResourceType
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
