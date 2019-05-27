<?php

namespace Capture\EnumType;

/**
 * This class stands for CaptureErrorCodeType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Specific error codes for the capture service - INF_S03_xxxx: Infrastructure errors (system, storage, network, memory, processor) - DAT_S03_xxxx: Data errors (validation, missing, duplication) - SVC_S03_xxxx: Operation errors
 * (existence, support, lock, connection, failure) - SEC_S03_xxxx: Security errors (authentication, authorization).
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class CaptureErrorCodeType
{
    /**
     * Constant for value 'SVC_S03_0001'.
     *
     * @return string 'SVC_S03_0001'
     */
    const VALUE_SVC_S_03_0001 = 'SVC_S03_0001';
    /**
     * Constant for value 'SVC_S03_0002'.
     *
     * @return string 'SVC_S03_0002'
     */
    const VALUE_SVC_S_03_0002 = 'SVC_S03_0002';
    /**
     * Constant for value 'DAT_S03_0001'.
     *
     * @return string 'DAT_S03_0001'
     */
    const VALUE_DAT_S_03_0001 = 'DAT_S03_0001';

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
     * @uses self::VALUE_SVC_S_03_0001
     * @uses self::VALUE_SVC_S_03_0002
     * @uses self::VALUE_DAT_S_03_0001
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_SVC_S_03_0001,
            self::VALUE_SVC_S_03_0002,
            self::VALUE_DAT_S_03_0001,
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
