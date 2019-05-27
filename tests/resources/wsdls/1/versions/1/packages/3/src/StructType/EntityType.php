<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for entityType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class EntityType extends AbstractStructBase
{
    /**
     * The contactDetails
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ContactDetailsType[]
     */
    public $contactDetails;
    /**
     * The organisationDetails
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\OrganisationDetailsType[]
     */
    public $organisationDetails;
    /**
     * The role
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\Role[]
     */
    public $role;
    /**
     * The entityId.
     *
     * @var string
     */
    public $entityId;

    /**
     * Constructor method for entityType.
     *
     * @uses EntityType::setContactDetails()
     * @uses EntityType::setOrganisationDetails()
     * @uses EntityType::setRole()
     * @uses EntityType::setEntityId()
     *
     * @param \Capture\StructType\ContactDetailsType[]      $contactDetails
     * @param \Capture\StructType\OrganisationDetailsType[] $organisationDetails
     * @param \Capture\StructType\Role[]                    $role
     * @param string                                        $entityId
     */
    public function __construct(array $contactDetails = [], array $organisationDetails = [], array $role = [], $entityId = null)
    {
        $this
            ->setContactDetails($contactDetails)
            ->setOrganisationDetails($organisationDetails)
            ->setRole($role)
            ->setEntityId($entityId);
    }

    /**
     * Get contactDetails value.
     *
     * @return \Capture\StructType\ContactDetailsType[]|null
     */
    public function getContactDetails()
    {
        return $this->contactDetails;
    }

    /**
     * Set contactDetails value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\ContactDetailsType[] $contactDetails
     *
     * @return \Capture\StructType\EntityType
     */
    public function setContactDetails(array $contactDetails = [])
    {
        foreach ($contactDetails as $entityTypeContactDetailsItem) {
            // validation for constraint: itemType
            if (!$entityTypeContactDetailsItem instanceof \Capture\StructType\ContactDetailsType) {
                throw new \InvalidArgumentException(sprintf('The contactDetails property can only contain items of \Capture\StructType\ContactDetailsType, "%s" given', is_object($entityTypeContactDetailsItem) ? get_class($entityTypeContactDetailsItem) : gettype($entityTypeContactDetailsItem)), __LINE__);
            }
        }
        $this->contactDetails = $contactDetails;

        return $this;
    }

    /**
     * Add item to contactDetails value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\ContactDetailsType $item
     *
     * @return \Capture\StructType\EntityType
     */
    public function addToContactDetails(\Capture\StructType\ContactDetailsType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\ContactDetailsType) {
            throw new \InvalidArgumentException(sprintf('The contactDetails property can only contain items of \Capture\StructType\ContactDetailsType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->contactDetails[] = $item;

        return $this;
    }

    /**
     * Get organisationDetails value.
     *
     * @return \Capture\StructType\OrganisationDetailsType[]|null
     */
    public function getOrganisationDetails()
    {
        return $this->organisationDetails;
    }

    /**
     * Set organisationDetails value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\OrganisationDetailsType[] $organisationDetails
     *
     * @return \Capture\StructType\EntityType
     */
    public function setOrganisationDetails(array $organisationDetails = [])
    {
        foreach ($organisationDetails as $entityTypeOrganisationDetailsItem) {
            // validation for constraint: itemType
            if (!$entityTypeOrganisationDetailsItem instanceof \Capture\StructType\OrganisationDetailsType) {
                throw new \InvalidArgumentException(sprintf('The organisationDetails property can only contain items of \Capture\StructType\OrganisationDetailsType, "%s" given', is_object($entityTypeOrganisationDetailsItem) ? get_class($entityTypeOrganisationDetailsItem) : gettype($entityTypeOrganisationDetailsItem)), __LINE__);
            }
        }
        $this->organisationDetails = $organisationDetails;

        return $this;
    }

    /**
     * Add item to organisationDetails value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\OrganisationDetailsType $item
     *
     * @return \Capture\StructType\EntityType
     */
    public function addToOrganisationDetails(\Capture\StructType\OrganisationDetailsType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\OrganisationDetailsType) {
            throw new \InvalidArgumentException(sprintf('The organisationDetails property can only contain items of \Capture\StructType\OrganisationDetailsType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->organisationDetails[] = $item;

        return $this;
    }

    /**
     * Get role value.
     *
     * @return \Capture\StructType\Role[]|null
     */
    public function getRole()
    {
        return $this->role;
    }

    /**
     * Set role value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\Role[] $role
     *
     * @return \Capture\StructType\EntityType
     */
    public function setRole(array $role = [])
    {
        foreach ($role as $entityTypeRoleItem) {
            // validation for constraint: itemType
            if (!$entityTypeRoleItem instanceof \Capture\StructType\Role) {
                throw new \InvalidArgumentException(sprintf('The role property can only contain items of \Capture\StructType\Role, "%s" given', is_object($entityTypeRoleItem) ? get_class($entityTypeRoleItem) : gettype($entityTypeRoleItem)), __LINE__);
            }
        }
        $this->role = $role;

        return $this;
    }

    /**
     * Add item to role value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\Role $item
     *
     * @return \Capture\StructType\EntityType
     */
    public function addToRole(\Capture\StructType\Role $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\Role) {
            throw new \InvalidArgumentException(sprintf('The role property can only contain items of \Capture\StructType\Role, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->role[] = $item;

        return $this;
    }

    /**
     * Get entityId value.
     *
     * @return string|null
     */
    public function getEntityId()
    {
        return $this->entityId;
    }

    /**
     * Set entityId value.
     *
     * @param string $entityId
     *
     * @return \Capture\StructType\EntityType
     */
    public function setEntityId($entityId = null)
    {
        // validation for constraint: string
        if (!is_null($entityId) && !is_string($entityId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($entityId)), __LINE__);
        }
        $this->entityId = $entityId;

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
     * @return \Capture\StructType\EntityType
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
