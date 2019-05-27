<?php

namespace Capture\EnumType;

/**
 * This class stands for QueueCommandType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Commands for the control and management of a queue. All commands are optional. | Required | Supported commands.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueueCommandType
{
    /**
     * Constant for value 'status'.
     *
     * @return string 'status'
     */
    const VALUE_STATUS = 'status';
    /**
     * Constant for value 'clear'.
     *
     * @return string 'clear'
     */
    const VALUE_CLEAR = 'clear';
    /**
     * Constant for value 'stop'.
     *
     * @return string 'stop'
     */
    const VALUE_STOP = 'stop';
    /**
     * Constant for value 'start'.
     *
     * @return string 'start'
     */
    const VALUE_START = 'start';
    /**
     * Constant for value 'lock'.
     *
     * @return string 'lock'
     */
    const VALUE_LOCK = 'lock';
    /**
     * Constant for value 'unlock'.
     *
     * @return string 'unlock'
     */
    const VALUE_UNLOCK = 'unlock';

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
     * @uses self::VALUE_STATUS
     * @uses self::VALUE_CLEAR
     * @uses self::VALUE_STOP
     * @uses self::VALUE_START
     * @uses self::VALUE_LOCK
     * @uses self::VALUE_UNLOCK
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_STATUS,
            self::VALUE_CLEAR,
            self::VALUE_STOP,
            self::VALUE_START,
            self::VALUE_LOCK,
            self::VALUE_UNLOCK,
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
