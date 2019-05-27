<?php

namespace Capture\EnumType;

/**
 * This class stands for JobStatusType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: All possible states for a job.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class JobStatusType
{
    /**
     * Constant for value 'queued'.
     *
     * @return string 'queued'
     */
    const VALUE_QUEUED = 'queued';
    /**
     * Constant for value 'running'.
     *
     * @return string 'running'
     */
    const VALUE_RUNNING = 'running';
    /**
     * Constant for value 'paused'.
     *
     * @return string 'paused'
     */
    const VALUE_PAUSED = 'paused';
    /**
     * Constant for value 'completed'.
     *
     * @return string 'completed'
     */
    const VALUE_COMPLETED = 'completed';
    /**
     * Constant for value 'canceled'.
     *
     * @return string 'canceled'
     */
    const VALUE_CANCELED = 'canceled';
    /**
     * Constant for value 'stopped'.
     *
     * @return string 'stopped'
     */
    const VALUE_STOPPED = 'stopped';
    /**
     * Constant for value 'failed'.
     *
     * @return string 'failed'
     */
    const VALUE_FAILED = 'failed';
    /**
     * Constant for value 'cleaned'.
     *
     * @return string 'cleaned'
     */
    const VALUE_CLEANED = 'cleaned';
    /**
     * Constant for value 'unknown'.
     *
     * @return string 'unknown'
     */
    const VALUE_UNKNOWN = 'unknown';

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
     * @uses self::VALUE_QUEUED
     * @uses self::VALUE_RUNNING
     * @uses self::VALUE_PAUSED
     * @uses self::VALUE_COMPLETED
     * @uses self::VALUE_CANCELED
     * @uses self::VALUE_STOPPED
     * @uses self::VALUE_FAILED
     * @uses self::VALUE_CLEANED
     * @uses self::VALUE_UNKNOWN
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_QUEUED,
            self::VALUE_RUNNING,
            self::VALUE_PAUSED,
            self::VALUE_COMPLETED,
            self::VALUE_CANCELED,
            self::VALUE_STOPPED,
            self::VALUE_FAILED,
            self::VALUE_CLEANED,
            self::VALUE_UNKNOWN,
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
