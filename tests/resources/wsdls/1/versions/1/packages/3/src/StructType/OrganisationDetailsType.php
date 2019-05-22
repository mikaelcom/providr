<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for organisationDetailsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class OrganisationDetailsType extends AbstractStructBase
{
    /**
     * The organisationName
     * Meta informations extracted from the WSDL
     * - documentation: The organisation name is optional as an organisation maybe identified by its OrganisationId
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType[]
     */
    public $organisationName;
    /**
     * The organisationCode
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var string[]
     */
    public $organisationCode;
    /**
     * The organisationDepartment
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\OrganisationDepartment
     */
    public $organisationDepartment;
    /**
     * The details
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\DetailsType[]
     */
    public $details;
    /**
     * The contacts
     * Meta informations extracted from the WSDL
     * - documentation: Useful to provide contact information particularly is no other person information is otherwise provided.
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\EntityType[]
     */
    public $contacts;
    /**
     * The organisationId.
     *
     * @var string
     */
    public $organisationId;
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
     * Constructor method for organisationDetailsType.
     *
     * @uses OrganisationDetailsType::setOrganisationName()
     * @uses OrganisationDetailsType::setOrganisationCode()
     * @uses OrganisationDetailsType::setOrganisationDepartment()
     * @uses OrganisationDetailsType::setDetails()
     * @uses OrganisationDetailsType::setContacts()
     * @uses OrganisationDetailsType::setOrganisationId()
     * @uses OrganisationDetailsType::setTypeLabel()
     * @uses OrganisationDetailsType::setTypeDefinition()
     * @uses OrganisationDetailsType::setTypeLink()
     * @uses OrganisationDetailsType::setTypeLanguage()
     *
     * @param \Capture\StructType\TextElementType[]      $organisationName
     * @param string[]                                   $organisationCode
     * @param \Capture\StructType\OrganisationDepartment $organisationDepartment
     * @param \Capture\StructType\DetailsType[]          $details
     * @param \Capture\StructType\EntityType[]           $contacts
     * @param string                                     $organisationId
     * @param string                                     $typeLabel
     * @param string                                     $typeDefinition
     * @param string                                     $typeLink
     * @param string                                     $typeLanguage
     */
    public function __construct(array $organisationName = [], array $organisationCode = [], \Capture\StructType\OrganisationDepartment $organisationDepartment = null, array $details = [], array $contacts = [], $organisationId = null, $typeLabel = null, $typeDefinition = null, $typeLink = null, $typeLanguage = null)
    {
        $this
            ->setOrganisationName($organisationName)
            ->setOrganisationCode($organisationCode)
            ->setOrganisationDepartment($organisationDepartment)
            ->setDetails($details)
            ->setContacts($contacts)
            ->setOrganisationId($organisationId)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink)
            ->setTypeLanguage($typeLanguage);
    }

    /**
     * Get organisationName value.
     *
     * @return \Capture\StructType\TextElementType[]|null
     */
    public function getOrganisationName()
    {
        return $this->organisationName;
    }

    /**
     * Set organisationName value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType[] $organisationName
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function setOrganisationName(array $organisationName = [])
    {
        foreach ($organisationName as $organisationDetailsTypeOrganisationNameItem) {
            // validation for constraint: itemType
            if (!$organisationDetailsTypeOrganisationNameItem instanceof \Capture\StructType\TextElementType) {
                throw new \InvalidArgumentException(sprintf('The organisationName property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($organisationDetailsTypeOrganisationNameItem) ? get_class($organisationDetailsTypeOrganisationNameItem) : gettype($organisationDetailsTypeOrganisationNameItem)), __LINE__);
            }
        }
        $this->organisationName = $organisationName;

        return $this;
    }

    /**
     * Add item to organisationName value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType $item
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function addToOrganisationName(\Capture\StructType\TextElementType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TextElementType) {
            throw new \InvalidArgumentException(sprintf('The organisationName property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->organisationName[] = $item;

        return $this;
    }

    /**
     * Get organisationCode value.
     *
     * @return string[]|null
     */
    public function getOrganisationCode()
    {
        return $this->organisationCode;
    }

    /**
     * Set organisationCode value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string[] $organisationCode
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function setOrganisationCode(array $organisationCode = [])
    {
        foreach ($organisationCode as $organisationDetailsTypeOrganisationCodeItem) {
            // validation for constraint: itemType
            if (!is_string($organisationDetailsTypeOrganisationCodeItem)) {
                throw new \InvalidArgumentException(sprintf('The organisationCode property can only contain items of anyURI, "%s" given', is_object($organisationDetailsTypeOrganisationCodeItem) ? get_class($organisationDetailsTypeOrganisationCodeItem) : gettype($organisationDetailsTypeOrganisationCodeItem)), __LINE__);
            }
        }
        $this->organisationCode = $organisationCode;

        return $this;
    }

    /**
     * Add item to organisationCode value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string $item
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function addToOrganisationCode($item)
    {
        // validation for constraint: itemType
        if (!is_string($item)) {
            throw new \InvalidArgumentException(sprintf('The organisationCode property can only contain items of anyURI, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->organisationCode[] = $item;

        return $this;
    }

    /**
     * Get organisationDepartment value.
     *
     * @return \Capture\StructType\OrganisationDepartment|null
     */
    public function getOrganisationDepartment()
    {
        return $this->organisationDepartment;
    }

    /**
     * Set organisationDepartment value.
     *
     * @param \Capture\StructType\OrganisationDepartment $organisationDepartment
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function setOrganisationDepartment(\Capture\StructType\OrganisationDepartment $organisationDepartment = null)
    {
        $this->organisationDepartment = $organisationDepartment;

        return $this;
    }

    /**
     * Get details value.
     *
     * @return \Capture\StructType\DetailsType[]|null
     */
    public function getDetails()
    {
        return $this->details;
    }

    /**
     * Set details value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\DetailsType[] $details
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function setDetails(array $details = [])
    {
        foreach ($details as $organisationDetailsTypeDetailsItem) {
            // validation for constraint: itemType
            if (!$organisationDetailsTypeDetailsItem instanceof \Capture\StructType\DetailsType) {
                throw new \InvalidArgumentException(sprintf('The details property can only contain items of \Capture\StructType\DetailsType, "%s" given', is_object($organisationDetailsTypeDetailsItem) ? get_class($organisationDetailsTypeDetailsItem) : gettype($organisationDetailsTypeDetailsItem)), __LINE__);
            }
        }
        $this->details = $details;

        return $this;
    }

    /**
     * Add item to details value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\DetailsType $item
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function addToDetails(\Capture\StructType\DetailsType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\DetailsType) {
            throw new \InvalidArgumentException(sprintf('The details property can only contain items of \Capture\StructType\DetailsType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->details[] = $item;

        return $this;
    }

    /**
     * Get contacts value.
     *
     * @return \Capture\StructType\EntityType[]|null
     */
    public function getContacts()
    {
        return $this->contacts;
    }

    /**
     * Set contacts value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType[] $contacts
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function setContacts(array $contacts = [])
    {
        foreach ($contacts as $organisationDetailsTypeContactsItem) {
            // validation for constraint: itemType
            if (!$organisationDetailsTypeContactsItem instanceof \Capture\StructType\EntityType) {
                throw new \InvalidArgumentException(sprintf('The contacts property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($organisationDetailsTypeContactsItem) ? get_class($organisationDetailsTypeContactsItem) : gettype($organisationDetailsTypeContactsItem)), __LINE__);
            }
        }
        $this->contacts = $contacts;

        return $this;
    }

    /**
     * Add item to contacts value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType $item
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function addToContacts(\Capture\StructType\EntityType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\EntityType) {
            throw new \InvalidArgumentException(sprintf('The contacts property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->contacts[] = $item;

        return $this;
    }

    /**
     * Get organisationId value.
     *
     * @return string|null
     */
    public function getOrganisationId()
    {
        return $this->organisationId;
    }

    /**
     * Set organisationId value.
     *
     * @param string $organisationId
     *
     * @return \Capture\StructType\OrganisationDetailsType
     */
    public function setOrganisationId($organisationId = null)
    {
        // validation for constraint: string
        if (!is_null($organisationId) && !is_string($organisationId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($organisationId)), __LINE__);
        }
        $this->organisationId = $organisationId;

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
     * @return \Capture\StructType\OrganisationDetailsType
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
     * @return \Capture\StructType\OrganisationDetailsType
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
     * @return \Capture\StructType\OrganisationDetailsType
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
     * @return \Capture\StructType\OrganisationDetailsType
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
     * @return \Capture\StructType\OrganisationDetailsType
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
