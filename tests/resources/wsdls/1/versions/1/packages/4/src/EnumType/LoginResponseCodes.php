<?php

namespace EnumType;

/**
 * This class stands for LoginResponseCodes EnumType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:LoginResponseCodes.
 */
class LoginResponseCodes
{
    /**
     * Constant for value 'lrcError'.
     *
     * @return string 'lrcError'
     */
    const VALUE_LRC_ERROR = 'lrcError';
    /**
     * Constant for value 'lrcOK'.
     *
     * @return string 'lrcOK'
     */
    const VALUE_LRC_OK = 'lrcOK';
    /**
     * Constant for value 'lrcInvalidUP'.
     *
     * @return string 'lrcInvalidUP'
     */
    const VALUE_LRC_INVALID_UP = 'lrcInvalidUP';
    /**
     * Constant for value 'lrcNotRegistered'.
     *
     * @return string 'lrcNotRegistered'
     */
    const VALUE_LRC_NOT_REGISTERED = 'lrcNotRegistered';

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
     * @uses self::VALUE_LRC_ERROR
     * @uses self::VALUE_LRC_OK
     * @uses self::VALUE_LRC_INVALID_UP
     * @uses self::VALUE_LRC_NOT_REGISTERED
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_LRC_ERROR,
            self::VALUE_LRC_OK,
            self::VALUE_LRC_INVALID_UP,
            self::VALUE_LRC_NOT_REGISTERED,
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
