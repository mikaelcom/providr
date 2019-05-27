<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SimpleFileLocatorType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Location of essence represented by a single file.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class SimpleFileLocatorType extends BMEssenceLocatorType
{
    /**
     * The file
     * Meta informations extracted from the WSDL
     * - documentation: Location of the essence-containing single file, such as an MXF OP-1a file. | Required | Whether on request, it must be present, may be interpreted or is not applicable. | Optional | Optional
     * - maxOccurs: 1
     * - minOccurs: 0.
     *
     * @var string
     */
    public $file;

    /**
     * Constructor method for SimpleFileLocatorType.
     *
     * @uses SimpleFileLocatorType::setFile()
     *
     * @param string $file
     */
    public function __construct($file = null)
    {
        $this
            ->setFile($file);
    }

    /**
     * Get file value.
     *
     * @return string|null
     */
    public function getFile()
    {
        return $this->file;
    }

    /**
     * Set file value.
     *
     * @param string $file
     *
     * @return \Capture\StructType\SimpleFileLocatorType
     */
    public function setFile($file = null)
    {
        // validation for constraint: string
        if (!is_null($file) && !is_string($file)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($file)), __LINE__);
        }
        $this->file = $file;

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
     * @return \Capture\StructType\SimpleFileLocatorType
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
