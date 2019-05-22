<?php

namespace EnumType;

/**
 * This class stands for ActionType EnumType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ActionType.
 */
class ActionType
{
    /**
     * Constant for value 'Save'.
     *
     * @return string 'Save'
     */
    const VALUE_SAVE = 'Save';
    /**
     * Constant for value 'Delete'.
     *
     * @return string 'Delete'
     */
    const VALUE_DELETE = 'Delete';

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
     * @uses self::VALUE_SAVE
     * @uses self::VALUE_DELETE
     *
     * @return string[]
     */
    public static function getValidValues()
    {
        return [
            self::VALUE_SAVE,
            self::VALUE_DELETE,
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
