<?php

namespace Capture\EnumType;

/**
 * This class stands for ScanningOrderType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Scanning order representation: whether the fields are ordered top (upper) or bottom (lower) field first.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class ScanningOrderType
{
    /**
     * Constant for value 'top'.
     *
     * @return string 'top'
     */
    const VALUE_TOP = 'top';
    /**
     * Constant for value 'bottom'.
     *
     * @return string 'bottom'
     */
    const VALUE_BOTTOM = 'bottom';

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
     * @uses self::VALUE_TOP
     * @uses self::VALUE_BOTTOM
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_TOP,
            self::VALUE_BOTTOM,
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
