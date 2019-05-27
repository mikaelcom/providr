<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for mimeType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Multipurpose Internet Mail Extensions Media Type for the physical essence representation. The MIME type can include any required or optional parameters after the type, separated by semicolons. Note that this MIME type refers to the
 * overall type of media, for example a folder containing P2 card data or an AS-02 bundle both use MXF file formats, setting this property to "application/mxf". | The format of the media type shall be as defined in IETF RFC 2046 and the MIME type should
 * be registered by IANA at http://www.iana.org/assignments/media-types/index.html. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class MimeType extends AbstractStructBase
{
    /**
     * The _.
     *
     * @var string
     */
    public $_;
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
     * Constructor method for mimeType.
     *
     * @uses MimeType::set_()
     * @uses MimeType::setTypeLabel()
     * @uses MimeType::setTypeDefinition()
     * @uses MimeType::setTypeLink()
     *
     * @param string $_
     * @param string $typeLabel
     * @param string $typeDefinition
     * @param string $typeLink
     */
    public function __construct($_ = null, $typeLabel = null, $typeDefinition = null, $typeLink = null)
    {
        $this
            ->set_($_)
            ->setTypeLabel($typeLabel)
            ->setTypeDefinition($typeDefinition)
            ->setTypeLink($typeLink);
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
     * @return \Capture\StructType\MimeType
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
     * @return \Capture\StructType\MimeType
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
     * @return \Capture\StructType\MimeType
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
     * @return \Capture\StructType\MimeType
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
     * @return \Capture\StructType\MimeType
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
