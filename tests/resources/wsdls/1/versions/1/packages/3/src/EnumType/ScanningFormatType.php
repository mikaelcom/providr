<?php

namespace Capture\EnumType;

/**
 * This class stands for ScanningFormatType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Scanning format representation: interlaced or progressive.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ScanningFormatType
{
    /**
     * Constant for value 'interlaced'.
     *
     * @return string 'interlaced'
     */
    const VALUE_INTERLACED = 'interlaced';
    /**
     * Constant for value 'progressive'.
     *
     * @return string 'progressive'
     */
    const VALUE_PROGRESSIVE = 'progressive';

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
     * @uses self::VALUE_INTERLACED
     * @uses self::VALUE_PROGRESSIVE
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_INTERLACED,
            self::VALUE_PROGRESSIVE,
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
