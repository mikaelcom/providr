<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BMEssenceLocatorType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Location of a physical representation of an item of content. Note that essence locations may be shared by multiple physical content formats and/or logical content items. For example, a folder structure taken from a camera may contain
 * both master-quality and proxy-quality versions. The same essence locator can be targeted by two different physical content formats for the same logical content item. As another example, an AS-02 bundle may contain two different editorial versions of
 * the same programme and can be referenced from two separate logical content items. | An essence locator may be the target of more than one references from a content format.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
abstract class BMEssenceLocatorType extends ResourceType
{
    /**
     * The storageType
     * Meta informations extracted from the WSDL
     * - documentation: Kind of storage for the essence, for example "online" or "hsm". | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\StorageType
     */
    public $storageType;
    /**
     * The locatorInfo
     * Meta informations extracted from the WSDL
     * - documentation: Describes the geographical location of the content, for example "New York". | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $locatorInfo;
    /**
     * The containerMimeType
     * Meta informations extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var \Capture\StructType\ContainerMimeType
     */
    public $containerMimeType;

    /**
     * Constructor method for BMEssenceLocatorType.
     *
     * @uses BMEssenceLocatorType::setStorageType()
     * @uses BMEssenceLocatorType::setLocatorInfo()
     * @uses BMEssenceLocatorType::setContainerMimeType()
     *
     * @param \Capture\StructType\StorageType       $storageType
     * @param string                                $locatorInfo
     * @param \Capture\StructType\ContainerMimeType $containerMimeType
     */
    public function __construct(\Capture\StructType\StorageType $storageType = null, $locatorInfo = null, \Capture\StructType\ContainerMimeType $containerMimeType = null)
    {
        $this
            ->setStorageType($storageType)
            ->setLocatorInfo($locatorInfo)
            ->setContainerMimeType($containerMimeType);
    }

    /**
     * Get storageType value.
     *
     * @return \Capture\StructType\StorageType|null
     */
    public function getStorageType()
    {
        return $this->storageType;
    }

    /**
     * Set storageType value.
     *
     * @param \Capture\StructType\StorageType $storageType
     *
     * @return \Capture\StructType\BMEssenceLocatorType
     */
    public function setStorageType(\Capture\StructType\StorageType $storageType = null)
    {
        $this->storageType = $storageType;

        return $this;
    }

    /**
     * Get locatorInfo value.
     *
     * @return string|null
     */
    public function getLocatorInfo()
    {
        return $this->locatorInfo;
    }

    /**
     * Set locatorInfo value.
     *
     * @param string $locatorInfo
     *
     * @return \Capture\StructType\BMEssenceLocatorType
     */
    public function setLocatorInfo($locatorInfo = null)
    {
        // validation for constraint: string
        if (!is_null($locatorInfo) && !is_string($locatorInfo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($locatorInfo)), __LINE__);
        }
        $this->locatorInfo = $locatorInfo;

        return $this;
    }

    /**
     * Get containerMimeType value.
     *
     * @return \Capture\StructType\ContainerMimeType|null
     */
    public function getContainerMimeType()
    {
        return $this->containerMimeType;
    }

    /**
     * Set containerMimeType value.
     *
     * @param \Capture\StructType\ContainerMimeType $containerMimeType
     *
     * @return \Capture\StructType\BMEssenceLocatorType
     */
    public function setContainerMimeType(\Capture\StructType\ContainerMimeType $containerMimeType = null)
    {
        $this->containerMimeType = $containerMimeType;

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
     * @return \Capture\StructType\BMEssenceLocatorType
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
