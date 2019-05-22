<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TransformAtomType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Parameters specific to the transform media service that can be re-used by other services. Note: Some parameters might be added to this type in future version of this specification to specify AV Process, etc.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class TransformAtomType extends AbstractStructBase
{
    /**
     * The videoFormat
     * Meta informations extracted from the WSDL
     * - documentation: Specifies the output video format. See 'videoFormat' in EBU tech 3293 for more information. | Required | Support or not. If supported, the video formats are supported. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\VideoFormatType
     */
    public $videoFormat;
    /**
     * The audioFormat
     * Meta informations extracted from the WSDL
     * - documentation: Specifies the output audio format. See 'audioFormat' in EBU tech 3293 for more information. | Required | Support or not. If supported, the audio formats are supported. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\AudioFormatType
     */
    public $audioFormat;
    /**
     * The containerFormat
     * Meta informations extracted from the WSDL
     * - documentation: Container/wrapper format of the output file. See "fileFormat" in EBU tech 3293 for more information. | Required | Support or not. If supported, the container formats are supported. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ContainerFormatType
     */
    public $containerFormat;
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
     * Constructor method for TransformAtomType.
     *
     * @uses TransformAtomType::setVideoFormat()
     * @uses TransformAtomType::setAudioFormat()
     * @uses TransformAtomType::setContainerFormat()
     * @uses TransformAtomType::setExtensionGroup()
     * @uses TransformAtomType::setExtensionAttributes()
     *
     * @param \Capture\StructType\VideoFormatType     $videoFormat
     * @param \Capture\StructType\AudioFormatType     $audioFormat
     * @param \Capture\StructType\ContainerFormatType $containerFormat
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct(\Capture\StructType\VideoFormatType $videoFormat = null, \Capture\StructType\AudioFormatType $audioFormat = null, \Capture\StructType\ContainerFormatType $containerFormat = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setVideoFormat($videoFormat)
            ->setAudioFormat($audioFormat)
            ->setContainerFormat($containerFormat)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get videoFormat value.
     *
     * @return \Capture\StructType\VideoFormatType|null
     */
    public function getVideoFormat()
    {
        return $this->videoFormat;
    }

    /**
     * Set videoFormat value.
     *
     * @param \Capture\StructType\VideoFormatType $videoFormat
     *
     * @return \Capture\StructType\TransformAtomType
     */
    public function setVideoFormat(\Capture\StructType\VideoFormatType $videoFormat = null)
    {
        $this->videoFormat = $videoFormat;

        return $this;
    }

    /**
     * Get audioFormat value.
     *
     * @return \Capture\StructType\AudioFormatType|null
     */
    public function getAudioFormat()
    {
        return $this->audioFormat;
    }

    /**
     * Set audioFormat value.
     *
     * @param \Capture\StructType\AudioFormatType $audioFormat
     *
     * @return \Capture\StructType\TransformAtomType
     */
    public function setAudioFormat(\Capture\StructType\AudioFormatType $audioFormat = null)
    {
        $this->audioFormat = $audioFormat;

        return $this;
    }

    /**
     * Get containerFormat value.
     *
     * @return \Capture\StructType\ContainerFormatType|null
     */
    public function getContainerFormat()
    {
        return $this->containerFormat;
    }

    /**
     * Set containerFormat value.
     *
     * @param \Capture\StructType\ContainerFormatType $containerFormat
     *
     * @return \Capture\StructType\TransformAtomType
     */
    public function setContainerFormat(\Capture\StructType\ContainerFormatType $containerFormat = null)
    {
        $this->containerFormat = $containerFormat;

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
     * @return \Capture\StructType\TransformAtomType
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
     * @return \Capture\StructType\TransformAtomType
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
     * @return \Capture\StructType\TransformAtomType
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
