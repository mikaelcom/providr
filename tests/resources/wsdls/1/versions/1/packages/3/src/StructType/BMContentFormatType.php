<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMContentFormatType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Format description and essence locations of a physical representation of single rendition of a logical content item. | Technical metadata describing this specific physical embodiment of the content. The description contains the
 * video, audio, data and container formats of the content format. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BMContentFormatType extends ResourceType
{
    /**
     * The bmEssenceLocators
     * Meta informations extracted from the WSDL
     * - documentation: Known locations for the content. | All the locations described shall store the same content and shall share the format description that is described by the formatCollection property of this content format. | Required | Whether on
     * request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\BMEssenceLocatorsType
     */
    public $bmEssenceLocators;
    /**
     * The formatCollection
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * - ref: bms:formatCollection.
     *
     * @var \Capture\StructType\FormatCollection
     */
    public $formatCollection;
    /**
     * The duration
     * Meta informations extracted from the WSDL
     * - documentation: Duration of the audio and/or visual content. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\DurationType
     */
    public $duration;
    /**
     * The hash
     * Meta informations extracted from the WSDL
     * - documentation: Hash code value calculated for the physical essence representation. | If the essence location is a collection of files rather than a single file and the hash is expected to be produced by a service, then the service shall describe
     * the algorithm used to calculate a hash value for multiple files. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\HashType
     */
    public $hash;
    /**
     * The packageSize
     * Meta informations extracted from the WSDL
     * - documentation: Size of the file or collection of files that provide the physical essence representation. | If the essence representation is a single file, this value shall be set and be equal to the file size. If the package is a collection of
     * files, rather than a single file, then the packageSize shall correspond to the sum of the sizes of the different components of the package. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional |
     * Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $packageSize;
    /**
     * The mimeType
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\MimeType
     */
    public $mimeType;

    /**
     * Constructor method for BMContentFormatType.
     *
     * @uses BMContentFormatType::setBmEssenceLocators()
     * @uses BMContentFormatType::setFormatCollection()
     * @uses BMContentFormatType::setDuration()
     * @uses BMContentFormatType::setHash()
     * @uses BMContentFormatType::setPackageSize()
     * @uses BMContentFormatType::setMimeType()
     *
     * @param \Capture\StructType\BMEssenceLocatorsType $bmEssenceLocators
     * @param \Capture\StructType\FormatCollection      $formatCollection
     * @param \Capture\StructType\DurationType          $duration
     * @param \Capture\StructType\HashType              $hash
     * @param int                                       $packageSize
     * @param \Capture\StructType\MimeType              $mimeType
     */
    public function __construct(\Capture\StructType\BMEssenceLocatorsType $bmEssenceLocators = null, \Capture\StructType\FormatCollection $formatCollection = null, \Capture\StructType\DurationType $duration = null, \Capture\StructType\HashType $hash = null, $packageSize = null, \Capture\StructType\MimeType $mimeType = null)
    {
        $this
            ->setBmEssenceLocators($bmEssenceLocators)
            ->setFormatCollection($formatCollection)
            ->setDuration($duration)
            ->setHash($hash)
            ->setPackageSize($packageSize)
            ->setMimeType($mimeType);
    }

    /**
     * Get bmEssenceLocators value.
     *
     * @return \Capture\StructType\BMEssenceLocatorsType|null
     */
    public function getBmEssenceLocators()
    {
        return $this->bmEssenceLocators;
    }

    /**
     * Set bmEssenceLocators value.
     *
     * @param \Capture\StructType\BMEssenceLocatorsType $bmEssenceLocators
     *
     * @return \Capture\StructType\BMContentFormatType
     */
    public function setBmEssenceLocators(\Capture\StructType\BMEssenceLocatorsType $bmEssenceLocators = null)
    {
        $this->bmEssenceLocators = $bmEssenceLocators;

        return $this;
    }

    /**
     * Get formatCollection value.
     *
     * @return \Capture\StructType\FormatCollection|null
     */
    public function getFormatCollection()
    {
        return $this->formatCollection;
    }

    /**
     * Set formatCollection value.
     *
     * @param \Capture\StructType\FormatCollection $formatCollection
     *
     * @return \Capture\StructType\BMContentFormatType
     */
    public function setFormatCollection(\Capture\StructType\FormatCollection $formatCollection = null)
    {
        $this->formatCollection = $formatCollection;

        return $this;
    }

    /**
     * Get duration value.
     *
     * @return \Capture\StructType\DurationType|null
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * Set duration value.
     *
     * @param \Capture\StructType\DurationType $duration
     *
     * @return \Capture\StructType\BMContentFormatType
     */
    public function setDuration(\Capture\StructType\DurationType $duration = null)
    {
        $this->duration = $duration;

        return $this;
    }

    /**
     * Get hash value.
     *
     * @return \Capture\StructType\HashType|null
     */
    public function getHash()
    {
        return $this->hash;
    }

    /**
     * Set hash value.
     *
     * @param \Capture\StructType\HashType $hash
     *
     * @return \Capture\StructType\BMContentFormatType
     */
    public function setHash(\Capture\StructType\HashType $hash = null)
    {
        $this->hash = $hash;

        return $this;
    }

    /**
     * Get packageSize value.
     *
     * @return int|null
     */
    public function getPackageSize()
    {
        return $this->packageSize;
    }

    /**
     * Set packageSize value.
     *
     * @param int $packageSize
     *
     * @return \Capture\StructType\BMContentFormatType
     */
    public function setPackageSize($packageSize = null)
    {
        // validation for constraint: int
        if (!is_null($packageSize) && !is_numeric($packageSize)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($packageSize)), __LINE__);
        }
        $this->packageSize = $packageSize;

        return $this;
    }

    /**
     * Get mimeType value.
     *
     * @return \Capture\StructType\MimeType|null
     */
    public function getMimeType()
    {
        return $this->mimeType;
    }

    /**
     * Set mimeType value.
     *
     * @param \Capture\StructType\MimeType $mimeType
     *
     * @return \Capture\StructType\BMContentFormatType
     */
    public function setMimeType(\Capture\StructType\MimeType $mimeType = null)
    {
        $this->mimeType = $mimeType;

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
     * @return \Capture\StructType\BMContentFormatType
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
