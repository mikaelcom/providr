<?php

namespace Capture\EnumType;

/**
 * This class stands for PriorityType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Acceptable priority values used to determine the execution order of jobs. See specification Part1 "Job Execution Priority".
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class PriorityType
{
    /**
     * Constant for value 'low'.
     *
     * @return string 'low'
     */
    const VALUE_LOW = 'low';
    /**
     * Constant for value 'medium'.
     *
     * @return string 'medium'
     */
    const VALUE_MEDIUM = 'medium';
    /**
     * Constant for value 'high'.
     *
     * @return string 'high'
     */
    const VALUE_HIGH = 'high';
    /**
     * Constant for value 'urgent'.
     *
     * @return string 'urgent'
     */
    const VALUE_URGENT = 'urgent';
    /**
     * Constant for value 'immediate'.
     *
     * @return string 'immediate'
     */
    const VALUE_IMMEDIATE = 'immediate';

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
     * @uses self::VALUE_LOW
     * @uses self::VALUE_MEDIUM
     * @uses self::VALUE_HIGH
     * @uses self::VALUE_URGENT
     * @uses self::VALUE_IMMEDIATE
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_LOW,
            self::VALUE_MEDIUM,
            self::VALUE_HIGH,
            self::VALUE_URGENT,
            self::VALUE_IMMEDIATE,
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
