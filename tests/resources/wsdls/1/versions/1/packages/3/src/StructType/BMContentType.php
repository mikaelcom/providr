<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMContentType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Logical items of content, representing a sequence of frames and/or samples that have a fixed length and are intended to be played sequentially from end-to-end. | Logical content items should be used to representing a single version
 * of a programme or clip that has many different renditions, e.g. different encodings. Logical content items shall not be used to represent different editorial versions of content, such as a different cut of a programme created for a different
 * audience.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BMContentType extends ResourceType
{
    /**
     * The bmContentFormats
     * Meta informations extracted from the WSDL
     * - documentation: List of different content formats that provide physical representations of the logical content item. Content formats are different renditions of the same content, differing in the way they are encoded. Content formats have technical
     * metadata. | All content formats shall have the same play time, with the exception of minor alterations due to frame rate conversions. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\BMContentFormatsType
     */
    public $bmContentFormats;
    /**
     * The descriptions
     * Meta informations extracted from the WSDL
     * - documentation: Non-technical descriptions of the logical content. It is recommended that a basic description of the content items is included by making use of the FIMS description metadata schema (http://description.fims.tv), which is based on a
     * subset of descriptive metadata fields from EBUCore and Dublin Core. This will be useful for interoperable monitoring applications by providing a consistent place where, say, a title field can be found for presentation in a GUI. Content items may have
     * many different descriptions for different purposes, such as for archiving, presentation, rights management and contributor management. For this purpose, the use of multiple descriptions in included. Also, a programme may be an episode that is part of
     * a series that is part of a brand and the descriptions of each level in that hierarchy could be included (by reference) here. | At least one description of a logical content item should be provided. One of the descriptions should include an element
     * containing the basic metadata described according to the FIMS description scheme (http://description.fims.tv). | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\DescriptionsType
     */
    public $descriptions;

    /**
     * Constructor method for BMContentType.
     *
     * @uses BMContentType::setBmContentFormats()
     * @uses BMContentType::setDescriptions()
     *
     * @param \Capture\StructType\BMContentFormatsType $bmContentFormats
     * @param \Capture\StructType\DescriptionsType     $descriptions
     */
    public function __construct(\Capture\StructType\BMContentFormatsType $bmContentFormats = null, \Capture\StructType\DescriptionsType $descriptions = null)
    {
        $this
            ->setBmContentFormats($bmContentFormats)
            ->setDescriptions($descriptions);
    }

    /**
     * Get bmContentFormats value.
     *
     * @return \Capture\StructType\BMContentFormatsType|null
     */
    public function getBmContentFormats()
    {
        return $this->bmContentFormats;
    }

    /**
     * Set bmContentFormats value.
     *
     * @param \Capture\StructType\BMContentFormatsType $bmContentFormats
     *
     * @return \Capture\StructType\BMContentType
     */
    public function setBmContentFormats(\Capture\StructType\BMContentFormatsType $bmContentFormats = null)
    {
        $this->bmContentFormats = $bmContentFormats;

        return $this;
    }

    /**
     * Get descriptions value.
     *
     * @return \Capture\StructType\DescriptionsType|null
     */
    public function getDescriptions()
    {
        return $this->descriptions;
    }

    /**
     * Set descriptions value.
     *
     * @param \Capture\StructType\DescriptionsType $descriptions
     *
     * @return \Capture\StructType\BMContentType
     */
    public function setDescriptions(\Capture\StructType\DescriptionsType $descriptions = null)
    {
        $this->descriptions = $descriptions;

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
     * @return \Capture\StructType\BMContentType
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
