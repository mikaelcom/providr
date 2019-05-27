<?php

namespace EnumType;

/**
 * This class stands for LoginResponseErrorCodes EnumType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:LoginResponseErrorCodes.
 */
class LoginResponseErrorCodes
{
    /**
     * Constant for value 'lrecNoError'.
     *
     * @return string 'lrecNoError'
     */
    const VALUE_LREC_NO_ERROR = 'lrecNoError';
    /**
     * Constant for value 'lrecInvalidEmail'.
     *
     * @return string 'lrecInvalidEmail'
     */
    const VALUE_LREC_INVALID_EMAIL = 'lrecInvalidEmail';
    /**
     * Constant for value 'lrecDBConnection'.
     *
     * @return string 'lrecDBConnection'
     */
    const VALUE_LREC_DBCONNECTION = 'lrecDBConnection';
    /**
     * Constant for value 'lrecServiceNotSupported'.
     *
     * @return string 'lrecServiceNotSupported'
     */
    const VALUE_LREC_SERVICE_NOT_SUPPORTED = 'lrecServiceNotSupported';
    /**
     * Constant for value 'lrecServiceNotAvailable'.
     *
     * @return string 'lrecServiceNotAvailable'
     */
    const VALUE_LREC_SERVICE_NOT_AVAILABLE = 'lrecServiceNotAvailable';
    /**
     * Constant for value 'lrecMaxLoginReached'.
     *
     * @return string 'lrecMaxLoginReached'
     */
    const VALUE_LREC_MAX_LOGIN_REACHED = 'lrecMaxLoginReached';
    /**
     * Constant for value 'lrecNoRole'.
     *
     * @return string 'lrecNoRole'
     */
    const VALUE_LREC_NO_ROLE = 'lrecNoRole';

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
     * @uses self::VALUE_LREC_NO_ERROR
     * @uses self::VALUE_LREC_INVALID_EMAIL
     * @uses self::VALUE_LREC_DBCONNECTION
     * @uses self::VALUE_LREC_SERVICE_NOT_SUPPORTED
     * @uses self::VALUE_LREC_SERVICE_NOT_AVAILABLE
     * @uses self::VALUE_LREC_MAX_LOGIN_REACHED
     * @uses self::VALUE_LREC_NO_ROLE
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_LREC_NO_ERROR,
            self::VALUE_LREC_INVALID_EMAIL,
            self::VALUE_LREC_DBCONNECTION,
            self::VALUE_LREC_SERVICE_NOT_SUPPORTED,
            self::VALUE_LREC_SERVICE_NOT_AVAILABLE,
            self::VALUE_LREC_MAX_LOGIN_REACHED,
            self::VALUE_LREC_NO_ROLE,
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
