<?php

namespace EnumType;

/**
 * This class stands for OutOfRouteCompliance EnumType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:OutOfRouteCompliance.
 */
class OutOfRouteCompliance
{
    /**
     * Constant for value 'Strict'.
     *
     * @return string 'Strict'
     */
    const VALUE_STRICT = 'Strict';
    /**
     * Constant for value 'Moderate'.
     *
     * @return string 'Moderate'
     */
    const VALUE_MODERATE = 'Moderate';
    /**
     * Constant for value 'None'.
     *
     * @return string 'None'
     */
    const VALUE_NONE = 'None';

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
     * @uses self::VALUE_STRICT
     * @uses self::VALUE_MODERATE
     * @uses self::VALUE_NONE
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_STRICT,
            self::VALUE_MODERATE,
            self::VALUE_NONE,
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
