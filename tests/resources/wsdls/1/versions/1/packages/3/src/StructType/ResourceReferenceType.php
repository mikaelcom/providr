<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ResourceReferenceType StructType
 * Meta informations extracted from the WSDL
 * - documentation: The source or target of a reference to a distinct resource. Resources include queues, jobs, assets, descriptions, formats and profiles.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ResourceReferenceType extends AbstractStructBase
{
    /**
     * The resourceID
     * Meta informations extracted from the WSDL
     * - documentation: Locally distinct identifier for the resource that can be used to make reference to the resource. The reference may also be globally unique. | Mandatory | Mandatory | This type provides a unique way to identify a resource. | Unique
     * identifiers that are based on SMPTE 2029, providing a generic representation for UUIDs, ULs and UMIDs. | Although empty IDs are permitted, these should only be used for initial requests where the server is expected to create an identifier.
     * - maxOccurs: 1
     * - minOccurs: 1
     * - union: UUID | UMID | UL | EmptyID.
     *
     * @var string
     */
    public $resourceID;
    /**
     * The revisionID
     * Meta informations extracted from the WSDL
     * - documentation: Identifier for the specific revision of the resource. Tracking the different versions of resources across systems enables different instances and versions of a resource to coexist at different locations and updated to be eventually
     * consistent according to local policy. | A reference to a resource that omits the revision identification of the resource shall indicate that the latest version is required. | Required | Support or not. | Optional | Optional | Identification of a
     * specific revision of a resource.
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $revisionID;
    /**
     * The location
     * Meta informations extracted from the WSDL
     * - documentation: A Uniform Resource Location that points to a specific instance of a resource at a location. | Reference to a resource that omits the location shall require resolution of the resourceID according to local policy. | Required | Support
     * or not. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $location;

    /**
     * Constructor method for ResourceReferenceType.
     *
     * @uses ResourceReferenceType::setResourceID()
     * @uses ResourceReferenceType::setRevisionID()
     * @uses ResourceReferenceType::setLocation()
     *
     * @param string $resourceID
     * @param string $revisionID
     * @param string $location
     */
    public function __construct($resourceID = null, $revisionID = null, $location = null)
    {
        $this
            ->setResourceID($resourceID)
            ->setRevisionID($revisionID)
            ->setLocation($location);
    }

    /**
     * Get resourceID value.
     *
     * @return string
     */
    public function getResourceID()
    {
        return $this->resourceID;
    }

    /**
     * Set resourceID value.
     *
     * @param string $resourceID
     *
     * @return \Capture\StructType\ResourceReferenceType
     */
    public function setResourceID($resourceID = null)
    {
        // validation for constraint: string
        if (!is_null($resourceID) && !is_string($resourceID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($resourceID)), __LINE__);
        }
        $this->resourceID = $resourceID;

        return $this;
    }

    /**
     * Get revisionID value.
     *
     * @return string|null
     */
    public function getRevisionID()
    {
        return $this->revisionID;
    }

    /**
     * Set revisionID value.
     *
     * @param string $revisionID
     *
     * @return \Capture\StructType\ResourceReferenceType
     */
    public function setRevisionID($revisionID = null)
    {
        // validation for constraint: string
        if (!is_null($revisionID) && !is_string($revisionID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($revisionID)), __LINE__);
        }
        $this->revisionID = $revisionID;

        return $this;
    }

    /**
     * Get location value.
     *
     * @return string|null
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * Set location value.
     *
     * @param string $location
     *
     * @return \Capture\StructType\ResourceReferenceType
     */
    public function setLocation($location = null)
    {
        // validation for constraint: string
        if (!is_null($location) && !is_string($location)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($location)), __LINE__);
        }
        $this->location = $location;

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
     * @return \Capture\StructType\ResourceReferenceType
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
