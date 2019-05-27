<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Legend StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:Legend.
 */
class Legend extends AbstractStructBase
{
    /**
     * The Type
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $Type;
    /**
     * The DrawOnMap
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $DrawOnMap;

    /**
     * Constructor method for Legend.
     *
     * @uses Legend::setType()
     * @uses Legend::setDrawOnMap()
     *
     * @param string $type
     * @param bool   $drawOnMap
     */
    public function __construct($type = null, $drawOnMap = null)
    {
        $this
            ->setType($type)
            ->setDrawOnMap($drawOnMap);
    }

    /**
     * Get Type value.
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->Type;
    }

    /**
     * Set Type value.
     *
     * @uses \EnumType\LegendType::valueIsValid()
     * @uses \EnumType\LegendType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $type
     *
     * @return \StructType\Legend
     */
    public function setType($type = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\LegendType::valueIsValid($type)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $type, implode(', ', \EnumType\LegendType::getValidValues())), __LINE__);
        }
        $this->Type = $type;

        return $this;
    }

    /**
     * Get DrawOnMap value.
     *
     * @return bool|null
     */
    public function getDrawOnMap()
    {
        return $this->DrawOnMap;
    }

    /**
     * Set DrawOnMap value.
     *
     * @param bool $drawOnMap
     *
     * @return \StructType\Legend
     */
    public function setDrawOnMap($drawOnMap = null)
    {
        $this->DrawOnMap = $drawOnMap;

        return $this;
    }

    /**
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\Legend
     */
    public static function __set_state(array $array)
    {
        return parent::__set_state($array);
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
