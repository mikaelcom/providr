<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CaptioningFormatType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Describes a captioning format and its purpose. | Underlying format for the captioning/subtitling being used. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional |
 * Attributes from other namespaces are permitted. Lax processing requests that a validator checks the attributes where access to the attribute's defining schema is available. | Attributes from the FIMS base namespace shall not be used.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptioningFormatType extends AbstractStructBase
{
    /**
     * The _.
     *
     * @var string
     */
    public $_;
    /**
     * The captioningSourceUri
     * Meta informations extracted from the WSDL
     * - documentation: Location of the file with the captioning/subtitling data. See '@captioningSourceUri' in EBU Tech 3293 for more information. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional |
     * Optional.
     *
     * @var string
     */
    public $captioningSourceUri;
    /**
     * The language
     * Meta informations extracted from the WSDL
     * - documentation: Language of the caption as delivered (e.g., en-UK). See 'captioningFormat - dc:language' in EBU Tech 3293 for more information. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional
     * | Optional.
     *
     * @var string
     */
    public $language;
    /**
     * The formatLabel.
     *
     * @var string
     */
    public $formatLabel;
    /**
     * The formatDefinition.
     *
     * @var string
     */
    public $formatDefinition;
    /**
     * The formatLink.
     *
     * @var string
     */
    public $formatLink;

    /**
     * Constructor method for CaptioningFormatType.
     *
     * @uses CaptioningFormatType::set_()
     * @uses CaptioningFormatType::setCaptioningSourceUri()
     * @uses CaptioningFormatType::setLanguage()
     * @uses CaptioningFormatType::setFormatLabel()
     * @uses CaptioningFormatType::setFormatDefinition()
     * @uses CaptioningFormatType::setFormatLink()
     *
     * @param string $_
     * @param string $captioningSourceUri
     * @param string $language
     * @param string $formatLabel
     * @param string $formatDefinition
     * @param string $formatLink
     */
    public function __construct($_ = null, $captioningSourceUri = null, $language = null, $formatLabel = null, $formatDefinition = null, $formatLink = null)
    {
        $this
            ->set_($_)
            ->setCaptioningSourceUri($captioningSourceUri)
            ->setLanguage($language)
            ->setFormatLabel($formatLabel)
            ->setFormatDefinition($formatDefinition)
            ->setFormatLink($formatLink);
    }

    /**
     * Get _ value.
     *
     * @return string|null
     */
    public function get_()
    {
        return $this->_;
    }

    /**
     * Set _ value.
     *
     * @param string $_
     *
     * @return \Capture\StructType\CaptioningFormatType
     */
    public function set_($_ = null)
    {
        // validation for constraint: string
        if (!is_null($_) && !is_string($_)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($_)), __LINE__);
        }
        $this->_ = $_;

        return $this;
    }

    /**
     * Get captioningSourceUri value.
     *
     * @return string|null
     */
    public function getCaptioningSourceUri()
    {
        return $this->captioningSourceUri;
    }

    /**
     * Set captioningSourceUri value.
     *
     * @param string $captioningSourceUri
     *
     * @return \Capture\StructType\CaptioningFormatType
     */
    public function setCaptioningSourceUri($captioningSourceUri = null)
    {
        // validation for constraint: string
        if (!is_null($captioningSourceUri) && !is_string($captioningSourceUri)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($captioningSourceUri)), __LINE__);
        }
        $this->captioningSourceUri = $captioningSourceUri;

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
     * @return \Capture\StructType\CaptioningFormatType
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
     * Get formatLabel value.
     *
     * @return string|null
     */
    public function getFormatLabel()
    {
        return $this->formatLabel;
    }

    /**
     * Set formatLabel value.
     *
     * @param string $formatLabel
     *
     * @return \Capture\StructType\CaptioningFormatType
     */
    public function setFormatLabel($formatLabel = null)
    {
        // validation for constraint: string
        if (!is_null($formatLabel) && !is_string($formatLabel)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($formatLabel)), __LINE__);
        }
        $this->formatLabel = $formatLabel;

        return $this;
    }

    /**
     * Get formatDefinition value.
     *
     * @return string|null
     */
    public function getFormatDefinition()
    {
        return $this->formatDefinition;
    }

    /**
     * Set formatDefinition value.
     *
     * @param string $formatDefinition
     *
     * @return \Capture\StructType\CaptioningFormatType
     */
    public function setFormatDefinition($formatDefinition = null)
    {
        // validation for constraint: string
        if (!is_null($formatDefinition) && !is_string($formatDefinition)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($formatDefinition)), __LINE__);
        }
        $this->formatDefinition = $formatDefinition;

        return $this;
    }

    /**
     * Get formatLink value.
     *
     * @return string|null
     */
    public function getFormatLink()
    {
        return $this->formatLink;
    }

    /**
     * Set formatLink value.
     *
     * @param string $formatLink
     *
     * @return \Capture\StructType\CaptioningFormatType
     */
    public function setFormatLink($formatLink = null)
    {
        // validation for constraint: string
        if (!is_null($formatLink) && !is_string($formatLink)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($formatLink)), __LINE__);
        }
        $this->formatLink = $formatLink;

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
     * @return \Capture\StructType\CaptioningFormatType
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
