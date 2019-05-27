<?php

namespace EnumType;

/**
 * This class stands for StopLabelType EnumType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:StopLabelType.
 */
class StopLabelType
{
    /**
     * Constant for value 'Name'.
     *
     * @return string 'Name'
     */
    const VALUE_NAME = 'Name';
    /**
     * Constant for value 'Number'.
     *
     * @return string 'Number'
     */
    const VALUE_NUMBER = 'Number';
    /**
     * Constant for value 'Both'.
     *
     * @return string 'Both'
     */
    const VALUE_BOTH = 'Both';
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
     * @uses self::VALUE_NAME
     * @uses self::VALUE_NUMBER
     * @uses self::VALUE_BOTH
     * @uses self::VALUE_NONE
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_NAME,
            self::VALUE_NUMBER,
            self::VALUE_BOTH,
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
