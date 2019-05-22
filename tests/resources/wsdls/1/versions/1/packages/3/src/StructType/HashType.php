<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for HashType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Provides information on the algorithm used in an integrity check process. It is based on the 'hash' type defined in SMPTE ST 2032.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class HashType extends AbstractStructBase
{
    /**
     * The hashFunction
     * Meta informations extracted from the WSDL
     * - documentation: The hash function used to hash the content (e.g. CRC32). | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\HashFunctionType
     */
    public $hashFunction;
    /**
     * The value
     * Meta informations extracted from the WSDL
     * - documentation: Hash (digest) value as a hexadecimal string. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $value;

    /**
     * Constructor method for HashType.
     *
     * @uses HashType::setHashFunction()
     * @uses HashType::setValue()
     *
     * @param \Capture\StructType\HashFunctionType $hashFunction
     * @param string                               $value
     */
    public function __construct(\Capture\StructType\HashFunctionType $hashFunction = null, $value = null)
    {
        $this
            ->setHashFunction($hashFunction)
            ->setValue($value);
    }

    /**
     * Get hashFunction value.
     *
     * @return \Capture\StructType\HashFunctionType
     */
    public function getHashFunction()
    {
        return $this->hashFunction;
    }

    /**
     * Set hashFunction value.
     *
     * @param \Capture\StructType\HashFunctionType $hashFunction
     *
     * @return \Capture\StructType\HashType
     */
    public function setHashFunction(\Capture\StructType\HashFunctionType $hashFunction = null)
    {
        $this->hashFunction = $hashFunction;

        return $this;
    }

    /**
     * Get value value.
     *
     * @return string
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * Set value value.
     *
     * @param string $value
     *
     * @return \Capture\StructType\HashType
     */
    public function setValue($value = null)
    {
        // validation for constraint: string
        if (!is_null($value) && !is_string($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($value)), __LINE__);
        }
        $this->value = $value;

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
     * @return \Capture\StructType\HashType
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
