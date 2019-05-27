<?php

namespace EnumType;

/**
 * This class stands for PostCodeType EnumType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:PostCodeType.
 */
class PostCodeType
{
    /**
     * Constant for value 'US'.
     *
     * @return string 'US'
     */
    const VALUE_US = 'US';
    /**
     * Constant for value 'Mexico'.
     *
     * @return string 'Mexico'
     */
    const VALUE_MEXICO = 'Mexico';
    /**
     * Constant for value 'Both'.
     *
     * @return string 'Both'
     */
    const VALUE_BOTH = 'Both';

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
     * @uses self::VALUE_US
     * @uses self::VALUE_MEXICO
     * @uses self::VALUE_BOTH
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_US,
            self::VALUE_MEXICO,
            self::VALUE_BOTH,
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
