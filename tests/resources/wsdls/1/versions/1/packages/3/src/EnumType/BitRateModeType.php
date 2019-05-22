<?php

namespace Capture\EnumType;

/**
 * This class stands for BitRateModeType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Representation of type of bitrate: constant or variable.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class BitRateModeType
{
    /**
     * Constant for value 'constant'.
     *
     * @return string 'constant'
     */
    const VALUE_CONSTANT = 'constant';
    /**
     * Constant for value 'variable'.
     *
     * @return string 'variable'
     */
    const VALUE_VARIABLE = 'variable';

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
     * @uses self::VALUE_CONSTANT
     * @uses self::VALUE_VARIABLE
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_CONSTANT,
            self::VALUE_VARIABLE,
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
