<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for rightsType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class RightsType extends AbstractStructBase
{
    /**
     * The rightsExpression
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType[]
     */
    public $rightsExpression;
    /**
     * The rightsLink
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $rightsLink;
    /**
     * The rightsHolder
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\EntityType
     */
    public $rightsHolder;
    /**
     * The exploitationIssues
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType
     */
    public $exploitationIssues;
    /**
     * The coverage
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\CoverageType
     */
    public $coverage;
    /**
     * The rightsClearanceFlag
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $rightsClearanceFlag;
    /**
     * The disclaimer
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType[]
     */
    public $disclaimer;
    /**
     * The rightsId
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\IdentifierType[]
     */
    public $rightsId;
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
     * Constructor method for rightsType.
     *
     * @uses RightsType::setRightsExpression()
     * @uses RightsType::setRightsLink()
     * @uses RightsType::setRightsHolder()
     * @uses RightsType::setExploitationIssues()
     * @uses RightsType::setCoverage()
     * @uses RightsType::setRightsClearanceFlag()
     * @uses RightsType::setDisclaimer()
     * @uses RightsType::setRightsId()
     * @uses RightsType::setContactDetails()
     * @uses RightsType::setTypeLabel()
     * @uses RightsType::setTypeDefinition()
     * @uses RightsType::setTypeLink()
     * @uses RightsType::setTypeLanguage()
     *
     * @param \Capture\StructType\TextElementType[]    $rightsExpression
     * @param string                                   $rightsLink
     * @param \Capture\StructType\EntityType           $rightsHolder
     * @param \Capture\StructType\TextElementType      $exploitationIssues
     * @param \Capture\StructType\CoverageType         $coverage
     * @param bool                                     $rightsClearanceFlag
     * @param \Capture\StructType\TextElementType[]    $disclaimer
     * @param \Capture\StructType\IdentifierType[]     $rightsId
     * @param \Capture\StructType\ContactDetailsType[] $contactDetails
     * @param string                                   $typeLabel
     * @param string                                   $typeDefinition
     * @param string                                   $typeLink
     * @param string                                   $typeLanguage
     */
    public function __construct(array $rightsExpression = [], $rightsLink = null, \Capture\StructType\EntityType $rightsHolder = null, \Capture\StructType\TextElementType $exploitationIssues = null, \Capture\StructType\CoverageType $coverage = null, $rightsClearanceFlag = null, array $disclaimer = [], array $rightsId = [], array $contactDetails = [], $typeLabel = null, $typeDefinition = null, $typeLink = null, $typeLanguage = null)
    {
        $this
            ->setRightsExpression($rightsExpression)
            ->setRightsLink($rightsLink)
            ->setRightsHolder($rightsHolder)
            ->setExploitationIssues($exploitationIssues)
            ->setCoverage($coverage)
            ->setRightsClearanceFlag($rightsClearanceFlag)
            ->setDisclaimer($disclaimer)
            ->setRightsId($rightsId)
            ->setContactDetails($contactDetails)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink)
            ->setTypeLanguage($typeLanguage);
    }

    /**
     * Get rightsExpression value.
     *
     * @return \Capture\StructType\TextElementType[]|null
     */
    public function getRightsExpression()
    {
        return $this->rightsExpression;
    }

    /**
     * Set rightsExpression value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType[] $rightsExpression
     *
     * @return \Capture\StructType\RightsType
     */
    public function setRightsExpression(array $rightsExpression = [])
    {
        foreach ($rightsExpression as $rightsTypeRightsExpressionItem) {
            // validation for constraint: itemType
            if (!$rightsTypeRightsExpressionItem instanceof \Capture\StructType\TextElementType) {
                throw new \InvalidArgumentException(sprintf('The rightsExpression property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($rightsTypeRightsExpressionItem) ? get_class($rightsTypeRightsExpressionItem) : gettype($rightsTypeRightsExpressionItem)), __LINE__);
            }
        }
        $this->rightsExpression = $rightsExpression;

        return $this;
    }

    /**
     * Add item to rightsExpression value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType $item
     *
     * @return \Capture\StructType\RightsType
     */
    public function addToRightsExpression(\Capture\StructType\TextElementType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TextElementType) {
            throw new \InvalidArgumentException(sprintf('The rightsExpression property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->rightsExpression[] = $item;

        return $this;
    }

    /**
     * Get rightsLink value.
     *
     * @return string|null
     */
    public function getRightsLink()
    {
        return $this->rightsLink;
    }

    /**
     * Set rightsLink value.
     *
     * @param string $rightsLink
     *
     * @return \Capture\StructType\RightsType
     */
    public function setRightsLink($rightsLink = null)
    {
        // validation for constraint: string
        if (!is_null($rightsLink) && !is_string($rightsLink)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($rightsLink)), __LINE__);
        }
        $this->rightsLink = $rightsLink;

        return $this;
    }

    /**
     * Get rightsHolder value.
     *
     * @return \Capture\StructType\EntityType|null
     */
    public function getRightsHolder()
    {
        return $this->rightsHolder;
    }

    /**
     * Set rightsHolder value.
     *
     * @param \Capture\StructType\EntityType $rightsHolder
     *
     * @return \Capture\StructType\RightsType
     */
    public function setRightsHolder(\Capture\StructType\EntityType $rightsHolder = null)
    {
        $this->rightsHolder = $rightsHolder;

        return $this;
    }

    /**
     * Get exploitationIssues value.
     *
     * @return \Capture\StructType\TextElementType|null
     */
    public function getExploitationIssues()
    {
        return $this->exploitationIssues;
    }

    /**
     * Set exploitationIssues value.
     *
     * @param \Capture\StructType\TextElementType $exploitationIssues
     *
     * @return \Capture\StructType\RightsType
     */
    public function setExploitationIssues(\Capture\StructType\TextElementType $exploitationIssues = null)
    {
        $this->exploitationIssues = $exploitationIssues;

        return $this;
    }

    /**
     * Get coverage value.
     *
     * @return \Capture\StructType\CoverageType|null
     */
    public function getCoverage()
    {
        return $this->coverage;
    }

    /**
     * Set coverage value.
     *
     * @param \Capture\StructType\CoverageType $coverage
     *
     * @return \Capture\StructType\RightsType
     */
    public function setCoverage(\Capture\StructType\CoverageType $coverage = null)
    {
        $this->coverage = $coverage;

        return $this;
    }

    /**
     * Get rightsClearanceFlag value.
     *
     * @return bool|null
     */
    public function getRightsClearanceFlag()
    {
        return $this->rightsClearanceFlag;
    }

    /**
     * Set rightsClearanceFlag value.
     *
     * @param bool $rightsClearanceFlag
     *
     * @return \Capture\StructType\RightsType
     */
    public function setRightsClearanceFlag($rightsClearanceFlag = null)
    {
        $this->rightsClearanceFlag = $rightsClearanceFlag;

        return $this;
    }

    /**
     * Get disclaimer value.
     *
     * @return \Capture\StructType\TextElementType[]|null
     */
    public function getDisclaimer()
    {
        return $this->disclaimer;
    }

    /**
     * Set disclaimer value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType[] $disclaimer
     *
     * @return \Capture\StructType\RightsType
     */
    public function setDisclaimer(array $disclaimer = [])
    {
        foreach ($disclaimer as $rightsTypeDisclaimerItem) {
            // validation for constraint: itemType
            if (!$rightsTypeDisclaimerItem instanceof \Capture\StructType\TextElementType) {
                throw new \InvalidArgumentException(sprintf('The disclaimer property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($rightsTypeDisclaimerItem) ? get_class($rightsTypeDisclaimerItem) : gettype($rightsTypeDisclaimerItem)), __LINE__);
            }
        }
        $this->disclaimer = $disclaimer;

        return $this;
    }

    /**
     * Add item to disclaimer value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType $item
     *
     * @return \Capture\StructType\RightsType
     */
    public function addToDisclaimer(\Capture\StructType\TextElementType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TextElementType) {
            throw new \InvalidArgumentException(sprintf('The disclaimer property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->disclaimer[] = $item;

        return $this;
    }

    /**
     * Get rightsId value.
     *
     * @return \Capture\StructType\IdentifierType[]|null
     */
    public function getRightsId()
    {
        return $this->rightsId;
    }

    /**
     * Set rightsId value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\IdentifierType[] $rightsId
     *
     * @return \Capture\StructType\RightsType
     */
    public function setRightsId(array $rightsId = [])
    {
        foreach ($rightsId as $rightsTypeRightsIdItem) {
            // validation for constraint: itemType
            if (!$rightsTypeRightsIdItem instanceof \Capture\StructType\IdentifierType) {
                throw new \InvalidArgumentException(sprintf('The rightsId property can only contain items of \Capture\StructType\IdentifierType, "%s" given', is_object($rightsTypeRightsIdItem) ? get_class($rightsTypeRightsIdItem) : gettype($rightsTypeRightsIdItem)), __LINE__);
            }
        }
        $this->rightsId = $rightsId;

        return $this;
    }

    /**
     * Add item to rightsId value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\IdentifierType $item
     *
     * @return \Capture\StructType\RightsType
     */
    public function addToRightsId(\Capture\StructType\IdentifierType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\IdentifierType) {
            throw new \InvalidArgumentException(sprintf('The rightsId property can only contain items of \Capture\StructType\IdentifierType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->rightsId[] = $item;

        return $this;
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
     * @return \Capture\StructType\RightsType
     */
    public function setContactDetails(array $contactDetails = [])
    {
        foreach ($contactDetails as $rightsTypeContactDetailsItem) {
            // validation for constraint: itemType
            if (!$rightsTypeContactDetailsItem instanceof \Capture\StructType\ContactDetailsType) {
                throw new \InvalidArgumentException(sprintf('The contactDetails property can only contain items of \Capture\StructType\ContactDetailsType, "%s" given', is_object($rightsTypeContactDetailsItem) ? get_class($rightsTypeContactDetailsItem) : gettype($rightsTypeContactDetailsItem)), __LINE__);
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
     * @return \Capture\StructType\RightsType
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
     * @return \Capture\StructType\RightsType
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
     * @return \Capture\StructType\RightsType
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
     * @return \Capture\StructType\RightsType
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
     * @return \Capture\StructType\RightsType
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
     * @return \Capture\StructType\RightsType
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
