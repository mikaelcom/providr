<?php

namespace Capture\EnumType;

/**
 * This class stands for JobCommandType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Commands for the control and management of a job. All commands are optional. | Required | Supported commands.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class JobCommandType
{
    /**
     * Constant for value 'cancel'.
     *
     * @return string 'cancel'
     */
    const VALUE_CANCEL = 'cancel';
    /**
     * Constant for value 'pause'.
     *
     * @return string 'pause'
     */
    const VALUE_PAUSE = 'pause';
    /**
     * Constant for value 'resume'.
     *
     * @return string 'resume'
     */
    const VALUE_RESUME = 'resume';
    /**
     * Constant for value 'restart'.
     *
     * @return string 'restart'
     */
    const VALUE_RESTART = 'restart';
    /**
     * Constant for value 'stop'.
     *
     * @return string 'stop'
     */
    const VALUE_STOP = 'stop';
    /**
     * Constant for value 'cleanup'.
     *
     * @return string 'cleanup'
     */
    const VALUE_CLEANUP = 'cleanup';
    /**
     * Constant for value 'modifyPriority'.
     *
     * @return string 'modifyPriority'
     */
    const VALUE_MODIFY_PRIORITY = 'modifyPriority';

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
     * @uses self::VALUE_CANCEL
     * @uses self::VALUE_PAUSE
     * @uses self::VALUE_RESUME
     * @uses self::VALUE_RESTART
     * @uses self::VALUE_STOP
     * @uses self::VALUE_CLEANUP
     * @uses self::VALUE_MODIFY_PRIORITY
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_CANCEL,
            self::VALUE_PAUSE,
            self::VALUE_RESUME,
            self::VALUE_RESTART,
            self::VALUE_STOP,
            self::VALUE_CLEANUP,
            self::VALUE_MODIFY_PRIORITY,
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
