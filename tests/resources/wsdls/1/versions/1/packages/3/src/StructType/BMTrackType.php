<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMTrackType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Tracks expose the underlying structural metadata of the content streams embedded inside a physical content essence. Examples of tracks are the separate audio and video streams inside an audiovisual content essence. Tracks have a
 * category, for example "main" (videoTrack), "audioDescription" (audioTrack), "closed captioning" (dataTrack). Tracks have also an identifier and a description. | The category of the track (e.g. "video"). | Optional | Optional.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BMTrackType extends AbstractStructBase
{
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
     * The trackID
     * Meta informations extracted from the WSDL
     * - documentation: Identifier of the track. | Optional | Optional | Unique identifiers that are based on SMPTE 2029, providing a generic representation for UUIDs, ULs and UMIDs. | Although empty IDs are permitted, these should only be used for initial
     * requests where the server is expected to create an identifier.
     * - use: optional
     * - union: UUID | UMID | UL | EmptyID.
     *
     * @var string
     */
    public $trackID;
    /**
     * The trackName
     * Meta informations extracted from the WSDL
     * - documentation: Name for the track. | Optional | Optional
     * - use: optional.
     *
     * @var string
     */
    public $trackName;
    /**
     * The language
     * Meta informations extracted from the WSDL
     * - documentation: Language of the track, such as the primary spoken language for an audio track. | Optional | Optional
     * - use: optional.
     *
     * @var string
     */
    public $language;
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
     * Constructor method for BMTrackType.
     *
     * @uses BMTrackType::setExtensionGroup()
     * @uses BMTrackType::setExtensionAttributes()
     * @uses BMTrackType::setTrackID()
     * @uses BMTrackType::setTrackName()
     * @uses BMTrackType::setLanguage()
     * @uses BMTrackType::setTypeLabel()
     * @uses BMTrackType::setTypeDefinition()
     * @uses BMTrackType::setTypeLink()
     *
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     * @param string                                  $trackID
     * @param string                                  $trackName
     * @param string                                  $language
     * @param string                                  $typeLabel
     * @param string                                  $typeDefinition
     * @param string                                  $typeLink
     */
    public function __construct(\Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null, $trackID = null, $trackName = null, $language = null, $typeLabel = null, $typeDefinition = null, $typeLink = null)
    {
        $this
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes)
            ->setTrackID($trackID)
            ->setTrackName($trackName)
            ->setLanguage($language)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink);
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
     * @return \Capture\StructType\BMTrackType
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
     * @return \Capture\StructType\BMTrackType
     */
    public function setExtensionAttributes(\Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this->ExtensionAttributes = $extensionAttributes;

        return $this;
    }

    /**
     * Get trackID value.
     *
     * @return string|null
     */
    public function getTrackID()
    {
        return $this->trackID;
    }

    /**
     * Set trackID value.
     *
     * @param string $trackID
     *
     * @return \Capture\StructType\BMTrackType
     */
    public function setTrackID($trackID = null)
    {
        // validation for constraint: string
        if (!is_null($trackID) && !is_string($trackID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($trackID)), __LINE__);
        }
        $this->trackID = $trackID;

        return $this;
    }

    /**
     * Get trackName value.
     *
     * @return string|null
     */
    public function getTrackName()
    {
        return $this->trackName;
    }

    /**
     * Set trackName value.
     *
     * @param string $trackName
     *
     * @return \Capture\StructType\BMTrackType
     */
    public function setTrackName($trackName = null)
    {
        // validation for constraint: string
        if (!is_null($trackName) && !is_string($trackName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($trackName)), __LINE__);
        }
        $this->trackName = $trackName;

        return $this;
    }

    /**
     * Get language value.
     *
     * @return string|null
     */
    public function getLanguage()
    {
        return $this->language;
    }

    /**
     * Set language value.
     *
     * @param string $language
     *
     * @return \Capture\StructType\BMTrackType
     */
    public function setLanguage($language = null)
    {
        // validation for constraint: string
        if (!is_null($language) && !is_string($language)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($language)), __LINE__);
        }
        $this->language = $language;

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
     * @return \Capture\StructType\BMTrackType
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
     * @return \Capture\StructType\BMTrackType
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
     * @return \Capture\StructType\BMTrackType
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \Capture\StructType\BMTrackType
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
