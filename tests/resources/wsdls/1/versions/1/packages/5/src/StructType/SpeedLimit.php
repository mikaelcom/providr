<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SpeedLimit StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SpeedLimit.
 */
class SpeedLimit extends AbstractStructBase
{
    /**
     * The Speed
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $Speed;
    /**
     * The SpeedType
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $SpeedType;
    /**
     * The SpeedTypeString
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SpeedTypeString;
    /**
     * The LinkIds
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $LinkIds;

    /**
     * Constructor method for SpeedLimit.
     *
     * @uses SpeedLimit::setSpeed()
     * @uses SpeedLimit::setSpeedType()
     * @uses SpeedLimit::setSpeedTypeString()
     * @uses SpeedLimit::setLinkIds()
     *
     * @param int    $speed
     * @param string $speedType
     * @param string $speedTypeString
     * @param string $linkIds
     */
    public function __construct($speed = null, $speedType = null, $speedTypeString = null, $linkIds = null)
    {
        $this
            ->setSpeed($speed)
            ->setSpeedType($speedType)
            ->setSpeedTypeString($speedTypeString)
            ->setLinkIds($linkIds);
    }

    /**
     * Get Speed value.
     *
     * @return int|null
     */
    public function getSpeed()
    {
        return $this->Speed;
    }

    /**
     * Set Speed value.
     *
     * @param int $speed
     *
     * @return \StructType\SpeedLimit
     */
    public function setSpeed($speed = null)
    {
        // validation for constraint: int
        if (!is_null($speed) && !is_numeric($speed)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($speed)), __LINE__);
        }
        $this->Speed = $speed;

        return $this;
    }

    /**
     * Get SpeedType value.
     *
     * @return string|null
     */
    public function getSpeedType()
    {
        return $this->SpeedType;
    }

    /**
     * Set SpeedType value.
     *
     * @uses \EnumType\SpeedLimitType::valueIsValid()
     * @uses \EnumType\SpeedLimitType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $speedType
     *
     * @return \StructType\SpeedLimit
     */
    public function setSpeedType($speedType = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\SpeedLimitType::valueIsValid($speedType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $speedType, implode(', ', \EnumType\SpeedLimitType::getValidValues())), __LINE__);
        }
        $this->SpeedType = $speedType;

        return $this;
    }

    /**
     * Get SpeedTypeString value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSpeedTypeString()
    {
        return isset($this->SpeedTypeString) ? $this->SpeedTypeString : null;
    }

    /**
     * Set SpeedTypeString value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $speedTypeString
     *
     * @return \StructType\SpeedLimit
     */
    public function setSpeedTypeString($speedTypeString = null)
    {
        // validation for constraint: string
        if (!is_null($speedTypeString) && !is_string($speedTypeString)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($speedTypeString)), __LINE__);
        }
        if (is_null($speedTypeString) || (is_array($speedTypeString) && empty($speedTypeString))) {
            unset($this->SpeedTypeString);
        } else {
            $this->SpeedTypeString = $speedTypeString;
        }

        return $this;
    }

    /**
     * Get LinkIds value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLinkIds()
    {
        return isset($this->LinkIds) ? $this->LinkIds : null;
    }

    /**
     * Set LinkIds value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $linkIds
     *
     * @return \StructType\SpeedLimit
     */
    public function setLinkIds($linkIds = null)
    {
        // validation for constraint: string
        if (!is_null($linkIds) && !is_string($linkIds)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($linkIds)), __LINE__);
        }
        if (is_null($linkIds) || (is_array($linkIds) && empty($linkIds))) {
            unset($this->LinkIds);
        } else {
            $this->LinkIds = $linkIds;
        }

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
     * @return \StructType\SpeedLimit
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
