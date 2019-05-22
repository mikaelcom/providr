<?php

namespace Capture\EnumType;

/**
 * This class stands for AudioSampleType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Audio sample representation: integer or floating point values.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class AudioSampleType
{
    /**
     * Constant for value 'float'.
     *
     * @return string 'float'
     */
    const VALUE_FLOAT = 'float';
    /**
     * Constant for value 'integer'.
     *
     * @return string 'integer'
     */
    const VALUE_INTEGER = 'integer';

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
     * @uses self::VALUE_FLOAT
     * @uses self::VALUE_INTEGER
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_FLOAT,
            self::VALUE_INTEGER,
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
