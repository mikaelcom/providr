<?php

namespace Capture\EnumType;

/**
 * This class stands for JobInfoSelectionType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Whether to return only mandatory elements or all elements.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class JobInfoSelectionType
{
    /**
     * Constant for value 'mandatory'.
     *
     * @return string 'mandatory'
     */
    const VALUE_MANDATORY = 'mandatory';
    /**
     * Constant for value 'all'.
     *
     * @return string 'all'
     */
    const VALUE_ALL = 'all';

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
     * @uses self::VALUE_MANDATORY
     * @uses self::VALUE_ALL
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_MANDATORY,
            self::VALUE_ALL,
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
