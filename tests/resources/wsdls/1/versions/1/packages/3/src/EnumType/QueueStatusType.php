<?php

namespace Capture\EnumType;

/**
 * This class stands for QueueStatusType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Current state of a queue.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueueStatusType
{
    /**
     * Constant for value 'started'.
     *
     * @return string 'started'
     */
    const VALUE_STARTED = 'started';
    /**
     * Constant for value 'stopped'.
     *
     * @return string 'stopped'
     */
    const VALUE_STOPPED = 'stopped';
    /**
     * Constant for value 'locked'.
     *
     * @return string 'locked'
     */
    const VALUE_LOCKED = 'locked';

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
     * @uses self::VALUE_STARTED
     * @uses self::VALUE_STOPPED
     * @uses self::VALUE_LOCKED
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_STARTED,
            self::VALUE_STOPPED,
            self::VALUE_LOCKED,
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
