<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for contactDetailsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ContactDetailsType extends AbstractStructBase
{
    /**
     * The name.
     *
     * @var string
     */
    public $name;
    /**
     * The givenName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $givenName;
    /**
     * The familyName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $familyName;
    /**
     * The otherGivenName
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var string[]
     */
    public $otherGivenName;
    /**
     * The suffix
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $suffix;
    /**
     * The salutation
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $salutation;
    /**
     * The username
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType[]
     */
    public $username;
    /**
     * The occupation
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType
     */
    public $occupation;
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
     * The stageName
     * Meta informations extracted from the WSDL
     * - documentation: For example, in the case the contact is a performing actor/actress, the stage name will be the fictitious character's name
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType[]
     */
    public $stageName;
    /**
     * The relatedContacts
     * Meta informations extracted from the WSDL
     * - documentation: This is used to identify contacts related to the contact being described
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\EntityType[]
     */
    public $relatedContacts;
    /**
     * The contactId.
     *
     * @var string
     */
    public $contactId;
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
     * Constructor method for contactDetailsType.
     *
     * @uses ContactDetailsType::setName()
     * @uses ContactDetailsType::setGivenName()
     * @uses ContactDetailsType::setFamilyName()
     * @uses ContactDetailsType::setOtherGivenName()
     * @uses ContactDetailsType::setSuffix()
     * @uses ContactDetailsType::setSalutation()
     * @uses ContactDetailsType::setUsername()
     * @uses ContactDetailsType::setOccupation()
     * @uses ContactDetailsType::setDetails()
     * @uses ContactDetailsType::setStageName()
     * @uses ContactDetailsType::setRelatedContacts()
     * @uses ContactDetailsType::setContactId()
     * @uses ContactDetailsType::setTypeLabel()
     * @uses ContactDetailsType::setTypeDefinition()
     * @uses ContactDetailsType::setTypeLink()
     * @uses ContactDetailsType::setTypeLanguage()
     *
     * @param string                                $name
     * @param string                                $givenName
     * @param string                                $familyName
     * @param string[]                              $otherGivenName
     * @param string                                $suffix
     * @param string                                $salutation
     * @param \Capture\StructType\TextElementType[] $username
     * @param \Capture\StructType\TextElementType   $occupation
     * @param \Capture\StructType\DetailsType[]     $details
     * @param \Capture\StructType\TextElementType[] $stageName
     * @param \Capture\StructType\EntityType[]      $relatedContacts
     * @param string                                $contactId
     * @param string                                $typeLabel
     * @param string                                $typeDefinition
     * @param string                                $typeLink
     * @param string                                $typeLanguage
     */
    public function __construct($name = null, $givenName = null, $familyName = null, array $otherGivenName = [], $suffix = null, $salutation = null, array $username = [], \Capture\StructType\TextElementType $occupation = null, array $details = [], array $stageName = [], array $relatedContacts = [], $contactId = null, $typeLabel = null, $typeDefinition = null, $typeLink = null, $typeLanguage = null)
    {
        $this
            ->setName($name)
            ->setGivenName($givenName)
            ->setFamilyName($familyName)
            ->setOtherGivenName($otherGivenName)
            ->setSuffix($suffix)
            ->setSalutation($salutation)
            ->setUsername($username)
            ->setOccupation($occupation)
            ->setDetails($details)
            ->setStageName($stageName)
            ->setRelatedContacts($relatedContacts)
            ->setContactId($contactId)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink)
            ->setTypeLanguage($typeLanguage);
    }

    /**
     * Get name value.
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set name value.
     *
     * @param string $name
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setName($name = null)
    {
        // validation for constraint: string
        if (!is_null($name) && !is_string($name)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($name)), __LINE__);
        }
        $this->name = $name;

        return $this;
    }

    /**
     * Get givenName value.
     *
     * @return string|null
     */
    public function getGivenName()
    {
        return $this->givenName;
    }

    /**
     * Set givenName value.
     *
     * @param string $givenName
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setGivenName($givenName = null)
    {
        // validation for constraint: string
        if (!is_null($givenName) && !is_string($givenName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($givenName)), __LINE__);
        }
        $this->givenName = $givenName;

        return $this;
    }

    /**
     * Get familyName value.
     *
     * @return string|null
     */
    public function getFamilyName()
    {
        return $this->familyName;
    }

    /**
     * Set familyName value.
     *
     * @param string $familyName
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setFamilyName($familyName = null)
    {
        // validation for constraint: string
        if (!is_null($familyName) && !is_string($familyName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($familyName)), __LINE__);
        }
        $this->familyName = $familyName;

        return $this;
    }

    /**
     * Get otherGivenName value.
     *
     * @return string[]|null
     */
    public function getOtherGivenName()
    {
        return $this->otherGivenName;
    }

    /**
     * Set otherGivenName value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string[] $otherGivenName
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setOtherGivenName(array $otherGivenName = [])
    {
        foreach ($otherGivenName as $contactDetailsTypeOtherGivenNameItem) {
            // validation for constraint: itemType
            if (!is_string($contactDetailsTypeOtherGivenNameItem)) {
                throw new \InvalidArgumentException(sprintf('The otherGivenName property can only contain items of string, "%s" given', is_object($contactDetailsTypeOtherGivenNameItem) ? get_class($contactDetailsTypeOtherGivenNameItem) : gettype($contactDetailsTypeOtherGivenNameItem)), __LINE__);
            }
        }
        $this->otherGivenName = $otherGivenName;

        return $this;
    }

    /**
     * Add item to otherGivenName value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string $item
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function addToOtherGivenName($item)
    {
        // validation for constraint: itemType
        if (!is_string($item)) {
            throw new \InvalidArgumentException(sprintf('The otherGivenName property can only contain items of string, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->otherGivenName[] = $item;

        return $this;
    }

    /**
     * Get suffix value.
     *
     * @return string|null
     */
    public function getSuffix()
    {
        return $this->suffix;
    }

    /**
     * Set suffix value.
     *
     * @param string $suffix
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setSuffix($suffix = null)
    {
        // validation for constraint: string
        if (!is_null($suffix) && !is_string($suffix)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($suffix)), __LINE__);
        }
        $this->suffix = $suffix;

        return $this;
    }

    /**
     * Get salutation value.
     *
     * @return string|null
     */
    public function getSalutation()
    {
        return $this->salutation;
    }

    /**
     * Set salutation value.
     *
     * @param string $salutation
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setSalutation($salutation = null)
    {
        // validation for constraint: string
        if (!is_null($salutation) && !is_string($salutation)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($salutation)), __LINE__);
        }
        $this->salutation = $salutation;

        return $this;
    }

    /**
     * Get username value.
     *
     * @return \Capture\StructType\TextElementType[]|null
     */
    public function getUsername()
    {
        return $this->username;
    }

    /**
     * Set username value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType[] $username
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setUsername(array $username = [])
    {
        foreach ($username as $contactDetailsTypeUsernameItem) {
            // validation for constraint: itemType
            if (!$contactDetailsTypeUsernameItem instanceof \Capture\StructType\TextElementType) {
                throw new \InvalidArgumentException(sprintf('The username property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($contactDetailsTypeUsernameItem) ? get_class($contactDetailsTypeUsernameItem) : gettype($contactDetailsTypeUsernameItem)), __LINE__);
            }
        }
        $this->username = $username;

        return $this;
    }

    /**
     * Add item to username value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType $item
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function addToUsername(\Capture\StructType\TextElementType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TextElementType) {
            throw new \InvalidArgumentException(sprintf('The username property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->username[] = $item;

        return $this;
    }

    /**
     * Get occupation value.
     *
     * @return \Capture\StructType\TextElementType|null
     */
    public function getOccupation()
    {
        return $this->occupation;
    }

    /**
     * Set occupation value.
     *
     * @param \Capture\StructType\TextElementType $occupation
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setOccupation(\Capture\StructType\TextElementType $occupation = null)
    {
        $this->occupation = $occupation;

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
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setDetails(array $details = [])
    {
        foreach ($details as $contactDetailsTypeDetailsItem) {
            // validation for constraint: itemType
            if (!$contactDetailsTypeDetailsItem instanceof \Capture\StructType\DetailsType) {
                throw new \InvalidArgumentException(sprintf('The details property can only contain items of \Capture\StructType\DetailsType, "%s" given', is_object($contactDetailsTypeDetailsItem) ? get_class($contactDetailsTypeDetailsItem) : gettype($contactDetailsTypeDetailsItem)), __LINE__);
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
     * @return \Capture\StructType\ContactDetailsType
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
     * Get stageName value.
     *
     * @return \Capture\StructType\TextElementType[]|null
     */
    public function getStageName()
    {
        return $this->stageName;
    }

    /**
     * Set stageName value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType[] $stageName
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setStageName(array $stageName = [])
    {
        foreach ($stageName as $contactDetailsTypeStageNameItem) {
            // validation for constraint: itemType
            if (!$contactDetailsTypeStageNameItem instanceof \Capture\StructType\TextElementType) {
                throw new \InvalidArgumentException(sprintf('The stageName property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($contactDetailsTypeStageNameItem) ? get_class($contactDetailsTypeStageNameItem) : gettype($contactDetailsTypeStageNameItem)), __LINE__);
            }
        }
        $this->stageName = $stageName;

        return $this;
    }

    /**
     * Add item to stageName value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType $item
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function addToStageName(\Capture\StructType\TextElementType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TextElementType) {
            throw new \InvalidArgumentException(sprintf('The stageName property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->stageName[] = $item;

        return $this;
    }

    /**
     * Get relatedContacts value.
     *
     * @return \Capture\StructType\EntityType[]|null
     */
    public function getRelatedContacts()
    {
        return $this->relatedContacts;
    }

    /**
     * Set relatedContacts value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType[] $relatedContacts
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setRelatedContacts(array $relatedContacts = [])
    {
        foreach ($relatedContacts as $contactDetailsTypeRelatedContactsItem) {
            // validation for constraint: itemType
            if (!$contactDetailsTypeRelatedContactsItem instanceof \Capture\StructType\EntityType) {
                throw new \InvalidArgumentException(sprintf('The relatedContacts property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($contactDetailsTypeRelatedContactsItem) ? get_class($contactDetailsTypeRelatedContactsItem) : gettype($contactDetailsTypeRelatedContactsItem)), __LINE__);
            }
        }
        $this->relatedContacts = $relatedContacts;

        return $this;
    }

    /**
     * Add item to relatedContacts value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType $item
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function addToRelatedContacts(\Capture\StructType\EntityType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\EntityType) {
            throw new \InvalidArgumentException(sprintf('The relatedContacts property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->relatedContacts[] = $item;

        return $this;
    }

    /**
     * Get contactId value.
     *
     * @return string|null
     */
    public function getContactId()
    {
        return $this->contactId;
    }

    /**
     * Set contactId value.
     *
     * @param string $contactId
     *
     * @return \Capture\StructType\ContactDetailsType
     */
    public function setContactId($contactId = null)
    {
        // validation for constraint: string
        if (!is_null($contactId) && !is_string($contactId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($contactId)), __LINE__);
        }
        $this->contactId = $contactId;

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
     * @return \Capture\StructType\ContactDetailsType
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
     * @return \Capture\StructType\ContactDetailsType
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
     * @return \Capture\StructType\ContactDetailsType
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
     * @return \Capture\StructType\ContactDetailsType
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
     * @return \Capture\StructType\ContactDetailsType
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
