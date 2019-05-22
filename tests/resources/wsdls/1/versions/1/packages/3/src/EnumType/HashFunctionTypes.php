<?php

namespace Capture\EnumType;

/**
 * This class stands for HashFunctionTypes EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Different hash functions that can be used to hash the content, as defined in SMPTE ST 2032.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class HashFunctionTypes
{
    /**
     * Constant for value 'CRC32'.
     *
     * @return string 'CRC32'
     */
    const VALUE_CRC_32 = 'CRC32';
    /**
     * Constant for value 'CRC64'.
     *
     * @return string 'CRC64'
     */
    const VALUE_CRC_64 = 'CRC64';
    /**
     * Constant for value 'MD5'.
     *
     * @return string 'MD5'
     */
    const VALUE_MD_5 = 'MD5';
    /**
     * Constant for value 'SHA1'.
     *
     * @return string 'SHA1'
     */
    const VALUE_SHA_1 = 'SHA1';
    /**
     * Constant for value 'SHA256'.
     *
     * @return string 'SHA256'
     */
    const VALUE_SHA_256 = 'SHA256';
    /**
     * Constant for value 'SHA384'.
     *
     * @return string 'SHA384'
     */
    const VALUE_SHA_384 = 'SHA384';
    /**
     * Constant for value 'SHA512'.
     *
     * @return string 'SHA512'
     */
    const VALUE_SHA_512 = 'SHA512';

    /**
     * Return true if value is allowed.
     *
     * @uses self::getValidValues()
     *
     * @param mixed $value value
     *
     * @return bool true|false
     */
    public static function valueIsValid($value)
    {
        return (null === $value) || in_array($value, self::getValidValues(), true);
    }

    /**
     * Return allowed values.
     *
     * @uses self::VALUE_CRC_32
     * @uses self::VALUE_CRC_64
     * @uses self::VALUE_MD_5
     * @uses self::VALUE_SHA_1
     * @uses self::VALUE_SHA_256
     * @uses self::VALUE_SHA_384
     * @uses self::VALUE_SHA_512
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_CRC_32,
            self::VALUE_CRC_64,
            self::VALUE_MD_5,
            self::VALUE_SHA_1,
            self::VALUE_SHA_256,
            self::VALUE_SHA_384,
            self::VALUE_SHA_512,
        ];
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
