<?php

namespace Capture\EnumType;

/**
 * This class stands for SourceType EnumType
 * Meta informations extracted from the WSDL
 * - documentation: Whether a connected source is controllable or uncontrollable.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class SourceType
{
    /**
     * Constant for value 'controllable'.
     *
     * @return string 'controllable'
     */
    const VALUE_CONTROLLABLE = 'controllable';
    /**
     * Constant for value 'uncontrolled'.
     *
     * @return string 'uncontrolled'
     */
    const VALUE_UNCONTROLLED = 'uncontrolled';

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
     * @uses self::VALUE_CONTROLLABLE
     * @uses self::VALUE_UNCONTROLLED
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_CONTROLLABLE,
            self::VALUE_UNCONTROLLED,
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
