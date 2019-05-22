<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for FolderLocatorType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Root of a folder structure that, taken as a whole including its children, represents an essence location that stores the rendition of the content described by the parent content format. | The folder and all of its children should be
 * presented within a single filing system.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class FolderLocatorType extends BMEssenceLocatorType
{
    /**
     * The folder
     * Meta informations extracted from the WSDL
     * - documentation: Root of a folder structure where the root and its children are an essence representation. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $folder;

    /**
     * Constructor method for FolderLocatorType.
     *
     * @uses FolderLocatorType::setFolder()
     *
     * @param string $folder
     */
    public function __construct($folder = null)
    {
        $this
            ->setFolder($folder);
    }

    /**
     * Get folder value.
     *
     * @return string|null
     */
    public function getFolder()
    {
        return $this->folder;
    }

    /**
     * Set folder value.
     *
     * @param string $folder
     *
     * @return \Capture\StructType\FolderLocatorType
     */
    public function setFolder($folder = null)
    {
        // validation for constraint: string
        if (!is_null($folder) && !is_string($folder)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($folder)), __LINE__);
        }
        $this->folder = $folder;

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
     * @return \Capture\StructType\FolderLocatorType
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
