<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ListFileLocatorType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Location of essence represented by a list of files that represent a single rendition of the content.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ListFileLocatorType extends BMEssenceLocatorType
{
    /**
     * The file
     * Meta informations extracted from the WSDL
     * - documentation: List of a collection of files that, taken together, represent an essence location. Note that the files are not necessarily stored in the folder, on the same disk resource or even on the same server. | Required | Whether on request,
     * it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var string[]
     */
    public $file;

    /**
     * Constructor method for ListFileLocatorType.
     *
     * @uses ListFileLocatorType::setFile()
     *
     * @param string[] $file
     */
    public function __construct(array $file = [])
    {
        $this
            ->setFile($file);
    }

    /**
     * Get file value.
     *
     * @return string[]|null
     */
    public function getFile()
    {
        return $this->file;
    }

    /**
     * Set file value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string[] $file
     *
     * @return \Capture\StructType\ListFileLocatorType
     */
    public function setFile(array $file = [])
    {
        foreach ($file as $listFileLocatorTypeFileItem) {
            // validation for constraint: itemType
            if (!is_string($listFileLocatorTypeFileItem)) {
                throw new \InvalidArgumentException(sprintf('The file property can only contain items of anyURI, "%s" given', is_object($listFileLocatorTypeFileItem) ? get_class($listFileLocatorTypeFileItem) : gettype($listFileLocatorTypeFileItem)), __LINE__);
            }
        }
        $this->file = $file;

        return $this;
    }

    /**
     * Add item to file value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string $item
     *
     * @return \Capture\StructType\ListFileLocatorType
     */
    public function addToFile($item)
    {
        // validation for constraint: itemType
        if (!is_string($item)) {
            throw new \InvalidArgumentException(sprintf('The file property can only contain items of anyURI, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->file[] = $item;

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
     * @return \Capture\StructType\ListFileLocatorType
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
