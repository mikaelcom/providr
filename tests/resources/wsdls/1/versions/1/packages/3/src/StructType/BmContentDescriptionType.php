<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for bmContentDescriptionType StructType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BmContentDescriptionType extends AbstractStructBase
{
    /**
     * The title
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TextElementType[]
     */
    public $title;
    /**
     * The alternativeTitle
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TitleType[]
     */
    public $alternativeTitle;
    /**
     * The creator
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\EntityType[]
     */
    public $creator;
    /**
     * The subject
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\SubjectType[]
     */
    public $subject;
    /**
     * The description
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\DescriptionType[]
     */
    public $description;
    /**
     * The publisher
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\EntityType[]
     */
    public $publisher;
    /**
     * The contributor
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\EntityType[]
     */
    public $contributor;
    /**
     * The date
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\DateType[]
     */
    public $date;
    /**
     * The type
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\TypeType[]
     */
    public $type;
    /**
     * The identifier
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\IdentifierType[]
     */
    public $identifier;
    /**
     * The language
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\LanguageType[]
     */
    public $language;
    /**
     * The coverage
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\CoverageType[]
     */
    public $coverage;
    /**
     * The rights
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\RightsType[]
     */
    public $rights;
    /**
     * The version
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $version;
    /**
     * The lang
     * Meta informations extracted from the WSDL
     * - ref: xml:lang.
     *
     * @var string
     */
    public $lang;

    /**
     * Constructor method for bmContentDescriptionType.
     *
     * @uses BmContentDescriptionType::setTitle()
     * @uses BmContentDescriptionType::setAlternativeTitle()
     * @uses BmContentDescriptionType::setCreator()
     * @uses BmContentDescriptionType::setSubject()
     * @uses BmContentDescriptionType::setDescription()
     * @uses BmContentDescriptionType::setPublisher()
     * @uses BmContentDescriptionType::setContributor()
     * @uses BmContentDescriptionType::setDate()
     * @uses BmContentDescriptionType::setType()
     * @uses BmContentDescriptionType::setIdentifier()
     * @uses BmContentDescriptionType::setLanguage()
     * @uses BmContentDescriptionType::setCoverage()
     * @uses BmContentDescriptionType::setRights()
     * @uses BmContentDescriptionType::setVersion()
     * @uses BmContentDescriptionType::setLang()
     *
     * @param \Capture\StructType\TextElementType[] $title
     * @param \Capture\StructType\TitleType[]       $alternativeTitle
     * @param \Capture\StructType\EntityType[]      $creator
     * @param \Capture\StructType\SubjectType[]     $subject
     * @param \Capture\StructType\DescriptionType[] $description
     * @param \Capture\StructType\EntityType[]      $publisher
     * @param \Capture\StructType\EntityType[]      $contributor
     * @param \Capture\StructType\DateType[]        $date
     * @param \Capture\StructType\TypeType[]        $type
     * @param \Capture\StructType\IdentifierType[]  $identifier
     * @param \Capture\StructType\LanguageType[]    $language
     * @param \Capture\StructType\CoverageType[]    $coverage
     * @param \Capture\StructType\RightsType[]      $rights
     * @param string                                $version
     * @param string                                $lang
     */
    public function __construct(array $title = [], array $alternativeTitle = [], array $creator = [], array $subject = [], array $description = [], array $publisher = [], array $contributor = [], array $date = [], array $type = [], array $identifier = [], array $language = [], array $coverage = [], array $rights = [], $version = null, $lang = null)
    {
        $this
            ->setTitle($title)
            ->setAlternativeTitle($alternativeTitle)
            ->setCreator($creator)
            ->setSubject($subject)
            ->setDescription($description)
            ->setPublisher($publisher)
            ->setContributor($contributor)
            ->setDate($date)
            ->setType($type)
            ->setIdentifier($identifier)
            ->setLanguage($language)
            ->setCoverage($coverage)
            ->setRights($rights)
            ->setVersion($version)
            ->setLang($lang);
    }

    /**
     * Get title value.
     *
     * @return \Capture\StructType\TextElementType[]|null
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set title value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType[] $title
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setTitle(array $title = [])
    {
        foreach ($title as $bmContentDescriptionTypeTitleItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeTitleItem instanceof \Capture\StructType\TextElementType) {
                throw new \InvalidArgumentException(sprintf('The title property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($bmContentDescriptionTypeTitleItem) ? get_class($bmContentDescriptionTypeTitleItem) : gettype($bmContentDescriptionTypeTitleItem)), __LINE__);
            }
        }
        $this->title = $title;

        return $this;
    }

    /**
     * Add item to title value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TextElementType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToTitle(\Capture\StructType\TextElementType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TextElementType) {
            throw new \InvalidArgumentException(sprintf('The title property can only contain items of \Capture\StructType\TextElementType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->title[] = $item;

        return $this;
    }

    /**
     * Get alternativeTitle value.
     *
     * @return \Capture\StructType\TitleType[]|null
     */
    public function getAlternativeTitle()
    {
        return $this->alternativeTitle;
    }

    /**
     * Set alternativeTitle value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TitleType[] $alternativeTitle
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setAlternativeTitle(array $alternativeTitle = [])
    {
        foreach ($alternativeTitle as $bmContentDescriptionTypeAlternativeTitleItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeAlternativeTitleItem instanceof \Capture\StructType\TitleType) {
                throw new \InvalidArgumentException(sprintf('The alternativeTitle property can only contain items of \Capture\StructType\TitleType, "%s" given', is_object($bmContentDescriptionTypeAlternativeTitleItem) ? get_class($bmContentDescriptionTypeAlternativeTitleItem) : gettype($bmContentDescriptionTypeAlternativeTitleItem)), __LINE__);
            }
        }
        $this->alternativeTitle = $alternativeTitle;

        return $this;
    }

    /**
     * Add item to alternativeTitle value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TitleType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToAlternativeTitle(\Capture\StructType\TitleType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TitleType) {
            throw new \InvalidArgumentException(sprintf('The alternativeTitle property can only contain items of \Capture\StructType\TitleType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->alternativeTitle[] = $item;

        return $this;
    }

    /**
     * Get creator value.
     *
     * @return \Capture\StructType\EntityType[]|null
     */
    public function getCreator()
    {
        return $this->creator;
    }

    /**
     * Set creator value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType[] $creator
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setCreator(array $creator = [])
    {
        foreach ($creator as $bmContentDescriptionTypeCreatorItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeCreatorItem instanceof \Capture\StructType\EntityType) {
                throw new \InvalidArgumentException(sprintf('The creator property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($bmContentDescriptionTypeCreatorItem) ? get_class($bmContentDescriptionTypeCreatorItem) : gettype($bmContentDescriptionTypeCreatorItem)), __LINE__);
            }
        }
        $this->creator = $creator;

        return $this;
    }

    /**
     * Add item to creator value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToCreator(\Capture\StructType\EntityType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\EntityType) {
            throw new \InvalidArgumentException(sprintf('The creator property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->creator[] = $item;

        return $this;
    }

    /**
     * Get subject value.
     *
     * @return \Capture\StructType\SubjectType[]|null
     */
    public function getSubject()
    {
        return $this->subject;
    }

    /**
     * Set subject value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\SubjectType[] $subject
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setSubject(array $subject = [])
    {
        foreach ($subject as $bmContentDescriptionTypeSubjectItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeSubjectItem instanceof \Capture\StructType\SubjectType) {
                throw new \InvalidArgumentException(sprintf('The subject property can only contain items of \Capture\StructType\SubjectType, "%s" given', is_object($bmContentDescriptionTypeSubjectItem) ? get_class($bmContentDescriptionTypeSubjectItem) : gettype($bmContentDescriptionTypeSubjectItem)), __LINE__);
            }
        }
        $this->subject = $subject;

        return $this;
    }

    /**
     * Add item to subject value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\SubjectType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToSubject(\Capture\StructType\SubjectType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\SubjectType) {
            throw new \InvalidArgumentException(sprintf('The subject property can only contain items of \Capture\StructType\SubjectType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->subject[] = $item;

        return $this;
    }

    /**
     * Get description value.
     *
     * @return \Capture\StructType\DescriptionType[]|null
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set description value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\DescriptionType[] $description
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setDescription(array $description = [])
    {
        foreach ($description as $bmContentDescriptionTypeDescriptionItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeDescriptionItem instanceof \Capture\StructType\DescriptionType) {
                throw new \InvalidArgumentException(sprintf('The description property can only contain items of \Capture\StructType\DescriptionType, "%s" given', is_object($bmContentDescriptionTypeDescriptionItem) ? get_class($bmContentDescriptionTypeDescriptionItem) : gettype($bmContentDescriptionTypeDescriptionItem)), __LINE__);
            }
        }
        $this->description = $description;

        return $this;
    }

    /**
     * Add item to description value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\DescriptionType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToDescription(\Capture\StructType\DescriptionType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\DescriptionType) {
            throw new \InvalidArgumentException(sprintf('The description property can only contain items of \Capture\StructType\DescriptionType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->description[] = $item;

        return $this;
    }

    /**
     * Get publisher value.
     *
     * @return \Capture\StructType\EntityType[]|null
     */
    public function getPublisher()
    {
        return $this->publisher;
    }

    /**
     * Set publisher value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType[] $publisher
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setPublisher(array $publisher = [])
    {
        foreach ($publisher as $bmContentDescriptionTypePublisherItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypePublisherItem instanceof \Capture\StructType\EntityType) {
                throw new \InvalidArgumentException(sprintf('The publisher property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($bmContentDescriptionTypePublisherItem) ? get_class($bmContentDescriptionTypePublisherItem) : gettype($bmContentDescriptionTypePublisherItem)), __LINE__);
            }
        }
        $this->publisher = $publisher;

        return $this;
    }

    /**
     * Add item to publisher value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToPublisher(\Capture\StructType\EntityType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\EntityType) {
            throw new \InvalidArgumentException(sprintf('The publisher property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->publisher[] = $item;

        return $this;
    }

    /**
     * Get contributor value.
     *
     * @return \Capture\StructType\EntityType[]|null
     */
    public function getContributor()
    {
        return $this->contributor;
    }

    /**
     * Set contributor value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType[] $contributor
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setContributor(array $contributor = [])
    {
        foreach ($contributor as $bmContentDescriptionTypeContributorItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeContributorItem instanceof \Capture\StructType\EntityType) {
                throw new \InvalidArgumentException(sprintf('The contributor property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($bmContentDescriptionTypeContributorItem) ? get_class($bmContentDescriptionTypeContributorItem) : gettype($bmContentDescriptionTypeContributorItem)), __LINE__);
            }
        }
        $this->contributor = $contributor;

        return $this;
    }

    /**
     * Add item to contributor value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\EntityType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToContributor(\Capture\StructType\EntityType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\EntityType) {
            throw new \InvalidArgumentException(sprintf('The contributor property can only contain items of \Capture\StructType\EntityType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->contributor[] = $item;

        return $this;
    }

    /**
     * Get date value.
     *
     * @return \Capture\StructType\DateType[]|null
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Set date value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\DateType[] $date
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setDate(array $date = [])
    {
        foreach ($date as $bmContentDescriptionTypeDateItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeDateItem instanceof \Capture\StructType\DateType) {
                throw new \InvalidArgumentException(sprintf('The date property can only contain items of \Capture\StructType\DateType, "%s" given', is_object($bmContentDescriptionTypeDateItem) ? get_class($bmContentDescriptionTypeDateItem) : gettype($bmContentDescriptionTypeDateItem)), __LINE__);
            }
        }
        $this->date = $date;

        return $this;
    }

    /**
     * Add item to date value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\DateType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToDate(\Capture\StructType\DateType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\DateType) {
            throw new \InvalidArgumentException(sprintf('The date property can only contain items of \Capture\StructType\DateType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->date[] = $item;

        return $this;
    }

    /**
     * Get type value.
     *
     * @return \Capture\StructType\TypeType[]|null
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set type value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TypeType[] $type
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setType(array $type = [])
    {
        foreach ($type as $bmContentDescriptionTypeTypeItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeTypeItem instanceof \Capture\StructType\TypeType) {
                throw new \InvalidArgumentException(sprintf('The type property can only contain items of \Capture\StructType\TypeType, "%s" given', is_object($bmContentDescriptionTypeTypeItem) ? get_class($bmContentDescriptionTypeTypeItem) : gettype($bmContentDescriptionTypeTypeItem)), __LINE__);
            }
        }
        $this->type = $type;

        return $this;
    }

    /**
     * Add item to type value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\TypeType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToType(\Capture\StructType\TypeType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\TypeType) {
            throw new \InvalidArgumentException(sprintf('The type property can only contain items of \Capture\StructType\TypeType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->type[] = $item;

        return $this;
    }

    /**
     * Get identifier value.
     *
     * @return \Capture\StructType\IdentifierType[]|null
     */
    public function getIdentifier()
    {
        return $this->identifier;
    }

    /**
     * Set identifier value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\IdentifierType[] $identifier
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setIdentifier(array $identifier = [])
    {
        foreach ($identifier as $bmContentDescriptionTypeIdentifierItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeIdentifierItem instanceof \Capture\StructType\IdentifierType) {
                throw new \InvalidArgumentException(sprintf('The identifier property can only contain items of \Capture\StructType\IdentifierType, "%s" given', is_object($bmContentDescriptionTypeIdentifierItem) ? get_class($bmContentDescriptionTypeIdentifierItem) : gettype($bmContentDescriptionTypeIdentifierItem)), __LINE__);
            }
        }
        $this->identifier = $identifier;

        return $this;
    }

    /**
     * Add item to identifier value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\IdentifierType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToIdentifier(\Capture\StructType\IdentifierType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\IdentifierType) {
            throw new \InvalidArgumentException(sprintf('The identifier property can only contain items of \Capture\StructType\IdentifierType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->identifier[] = $item;

        return $this;
    }

    /**
     * Get language value.
     *
     * @return \Capture\StructType\LanguageType[]|null
     */
    public function getLanguage()
    {
        return $this->language;
    }

    /**
     * Set language value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\LanguageType[] $language
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setLanguage(array $language = [])
    {
        foreach ($language as $bmContentDescriptionTypeLanguageItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeLanguageItem instanceof \Capture\StructType\LanguageType) {
                throw new \InvalidArgumentException(sprintf('The language property can only contain items of \Capture\StructType\LanguageType, "%s" given', is_object($bmContentDescriptionTypeLanguageItem) ? get_class($bmContentDescriptionTypeLanguageItem) : gettype($bmContentDescriptionTypeLanguageItem)), __LINE__);
            }
        }
        $this->language = $language;

        return $this;
    }

    /**
     * Add item to language value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\LanguageType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToLanguage(\Capture\StructType\LanguageType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\LanguageType) {
            throw new \InvalidArgumentException(sprintf('The language property can only contain items of \Capture\StructType\LanguageType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->language[] = $item;

        return $this;
    }

    /**
     * Get coverage value.
     *
     * @return \Capture\StructType\CoverageType[]|null
     */
    public function getCoverage()
    {
        return $this->coverage;
    }

    /**
     * Set coverage value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\CoverageType[] $coverage
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setCoverage(array $coverage = [])
    {
        foreach ($coverage as $bmContentDescriptionTypeCoverageItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeCoverageItem instanceof \Capture\StructType\CoverageType) {
                throw new \InvalidArgumentException(sprintf('The coverage property can only contain items of \Capture\StructType\CoverageType, "%s" given', is_object($bmContentDescriptionTypeCoverageItem) ? get_class($bmContentDescriptionTypeCoverageItem) : gettype($bmContentDescriptionTypeCoverageItem)), __LINE__);
            }
        }
        $this->coverage = $coverage;

        return $this;
    }

    /**
     * Add item to coverage value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\CoverageType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToCoverage(\Capture\StructType\CoverageType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\CoverageType) {
            throw new \InvalidArgumentException(sprintf('The coverage property can only contain items of \Capture\StructType\CoverageType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->coverage[] = $item;

        return $this;
    }

    /**
     * Get rights value.
     *
     * @return \Capture\StructType\RightsType[]|null
     */
    public function getRights()
    {
        return $this->rights;
    }

    /**
     * Set rights value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\RightsType[] $rights
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setRights(array $rights = [])
    {
        foreach ($rights as $bmContentDescriptionTypeRightsItem) {
            // validation for constraint: itemType
            if (!$bmContentDescriptionTypeRightsItem instanceof \Capture\StructType\RightsType) {
                throw new \InvalidArgumentException(sprintf('The rights property can only contain items of \Capture\StructType\RightsType, "%s" given', is_object($bmContentDescriptionTypeRightsItem) ? get_class($bmContentDescriptionTypeRightsItem) : gettype($bmContentDescriptionTypeRightsItem)), __LINE__);
            }
        }
        $this->rights = $rights;

        return $this;
    }

    /**
     * Add item to rights value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \Capture\StructType\RightsType $item
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function addToRights(\Capture\StructType\RightsType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \Capture\StructType\RightsType) {
            throw new \InvalidArgumentException(sprintf('The rights property can only contain items of \Capture\StructType\RightsType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->rights[] = $item;

        return $this;
    }

    /**
     * Get version value.
     *
     * @return string|null
     */
    public function getVersion()
    {
        return $this->version;
    }

    /**
     * Set version value.
     *
     * @param string $version
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setVersion($version = null)
    {
        // validation for constraint: string
        if (!is_null($version) && !is_string($version)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($version)), __LINE__);
        }
        $this->version = $version;

        return $this;
    }

    /**
     * Get lang value.
     *
     * @return string|null
     */
    public function getLang()
    {
        return $this->lang;
    }

    /**
     * Set lang value.
     *
     * @param string $lang
     *
     * @return \Capture\StructType\BmContentDescriptionType
     */
    public function setLang($lang = null)
    {
        // validation for constraint: string
        if (!is_null($lang) && !is_string($lang)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($lang)), __LINE__);
        }
        $this->lang = $lang;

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
     * @return \Capture\StructType\BmContentDescriptionType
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
