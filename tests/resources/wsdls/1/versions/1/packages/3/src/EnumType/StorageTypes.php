<?php

namespace Capture\EnumType;

/**
 * This class stands for StorageTypes EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Different kinds of storage media available (e.g. online on disk).
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class StorageTypes
{
    /**
     * Constant for value 'online'.
     *
     * @return string 'online'
     */
    const VALUE_ONLINE = 'online';
    /**
     * Constant for value 'offline'.
     *
     * @return string 'offline'
     */
    const VALUE_OFFLINE = 'offline';
    /**
     * Constant for value 'hsm'.
     *
     * @return string 'hsm'
     */
    const VALUE_HSM = 'hsm';
    /**
     * Constant for value 'archive'.
     *
     * @return string 'archive'
     */
    const VALUE_ARCHIVE = 'archive';
    /**
     * Constant for value 'playout'.
     *
     * @return string 'playout'
     */
    const VALUE_PLAYOUT = 'playout';
    /**
     * Constant for value 'other'.
     *
     * @return string 'other'
     */
    const VALUE_OTHER = 'other';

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
     * @uses self::VALUE_ONLINE
     * @uses self::VALUE_OFFLINE
     * @uses self::VALUE_HSM
     * @uses self::VALUE_ARCHIVE
     * @uses self::VALUE_PLAYOUT
     * @uses self::VALUE_OTHER
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_ONLINE,
            self::VALUE_OFFLINE,
            self::VALUE_HSM,
            self::VALUE_ARCHIVE,
            self::VALUE_PLAYOUT,
            self::VALUE_OTHER,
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
