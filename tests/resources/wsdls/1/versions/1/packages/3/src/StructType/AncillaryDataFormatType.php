<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AncillaryDataFormatType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Ancillary data packet type. See SMPTE ST 291 and SMPTE ST 436.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class AncillaryDataFormatType extends AbstractStructBase
{
    /**
     * The DID
     * Meta informations extracted from the WSDL
     * - documentation: ANC DID value. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $DID;
    /**
     * The SDID
     * Meta informations extracted from the WSDL
     * - documentation: ANC SDID value. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $SDID;
    /**
     * The lineNumber
     * Meta informations extracted from the WSDL
     * - documentation: Video line number containing the ANC packets of this type. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $lineNumber;
    /**
     * The wrappingType
     * Meta informations extracted from the WSDL
     * - documentation: Indicates HANC or VANC, and what field in which packets should be stored. See SMPTE ST 436 for legal values. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var int
     */
    public $wrappingType;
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
     * Constructor method for AncillaryDataFormatType.
     *
     * @uses AncillaryDataFormatType::setDID()
     * @uses AncillaryDataFormatType::setSDID()
     * @uses AncillaryDataFormatType::setLineNumber()
     * @uses AncillaryDataFormatType::setWrappingType()
     * @uses AncillaryDataFormatType::setExtensionGroup()
     * @uses AncillaryDataFormatType::setExtensionAttributes()
     *
     * @param int                                     $dID
     * @param int                                     $sDID
     * @param int                                     $lineNumber
     * @param int                                     $wrappingType
     * @param \Capture\StructType\ExtensionGroup      $extensionGroup
     * @param \Capture\StructType\ExtensionAttributes $extensionAttributes
     */
    public function __construct($dID = null, $sDID = null, $lineNumber = null, $wrappingType = null, \Capture\StructType\ExtensionGroup $extensionGroup = null, \Capture\StructType\ExtensionAttributes $extensionAttributes = null)
    {
        $this
            ->setDID($dID)
            ->setSDID($sDID)
            ->setLineNumber($lineNumber)
            ->setWrappingType($wrappingType)
            ->setExtensionGroup($extensionGroup)
            ->setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get DID value.
     *
     * @return int|null
     */
    public function getDID()
    {
        return $this->DID;
    }

    /**
     * Set DID value.
     *
     * @param int $dID
     *
     * @return \Capture\StructType\AncillaryDataFormatType
     */
    public function setDID($dID = null)
    {
        // validation for constraint: int
        if (!is_null($dID) && !is_numeric($dID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($dID)), __LINE__);
        }
        $this->DID = $dID;

        return $this;
    }

    /**
     * Get SDID value.
     *
     * @return int|null
     */
    public function getSDID()
    {
        return $this->SDID;
    }

    /**
     * Set SDID value.
     *
     * @param int $sDID
     *
     * @return \Capture\StructType\AncillaryDataFormatType
     */
    public function setSDID($sDID = null)
    {
        // validation for constraint: int
        if (!is_null($sDID) && !is_numeric($sDID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($sDID)), __LINE__);
        }
        $this->SDID = $sDID;

        return $this;
    }

    /**
     * Get lineNumber value.
     *
     * @return int|null
     */
    public function getLineNumber()
    {
        return $this->lineNumber;
    }

    /**
     * Set lineNumber value.
     *
     * @param int $lineNumber
     *
     * @return \Capture\StructType\AncillaryDataFormatType
     */
    public function setLineNumber($lineNumber = null)
    {
        // validation for constraint: int
        if (!is_null($lineNumber) && !is_numeric($lineNumber)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($lineNumber)), __LINE__);
        }
        $this->lineNumber = $lineNumber;

        return $this;
    }

    /**
     * Get wrappingType value.
     *
     * @return int|null
     */
    public function getWrappingType()
    {
        return $this->wrappingType;
    }

    /**
     * Set wrappingType value.
     *
     * @param int $wrappingType
     *
     * @return \Capture\StructType\AncillaryDataFormatType
     */
    public function setWrappingType($wrappingType = null)
    {
        // validation for constraint: int
        if (!is_null($wrappingType) && !is_numeric($wrappingType)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($wrappingType)), __LINE__);
        }
        $this->wrappingType = $wrappingType;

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
     * @return \Capture\StructType\AncillaryDataFormatType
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
     * @return \Capture\StructType\AncillaryDataFormatType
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
     * @return \Capture\StructType\AncillaryDataFormatType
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
