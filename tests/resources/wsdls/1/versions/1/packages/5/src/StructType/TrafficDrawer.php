<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TrafficDrawer StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TrafficDrawer.
 */
class TrafficDrawer extends AbstractStructBase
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
     * The TimeType
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $TimeType;
    /**
     * The DateAndTime
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\DateTimeType
     */
    public $DateAndTime;

    /**
     * Constructor method for TrafficDrawer.
     *
     * @uses TrafficDrawer::setType()
     * @uses TrafficDrawer::setTimeType()
     * @uses TrafficDrawer::setDateAndTime()
     *
     * @param string                   $type
     * @param string                   $timeType
     * @param \StructType\DateTimeType $dateAndTime
     */
    public function __construct($type = null, $timeType = null, \StructType\DateTimeType $dateAndTime = null)
    {
        $this
            ->setType($type)
            ->setTimeType($timeType)
            ->setDateAndTime($dateAndTime);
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
     * @uses \EnumType\TrafficType::valueIsValid()
     * @uses \EnumType\TrafficType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $type
     *
     * @return \StructType\TrafficDrawer
     */
    public function setType($type = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\TrafficType::valueIsValid($type)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $type, implode(', ', \EnumType\TrafficType::getValidValues())), __LINE__);
        }
        $this->Type = $type;

        return $this;
    }

    /**
     * Get TimeType value.
     *
     * @return string|null
     */
    public function getTimeType()
    {
        return $this->TimeType;
    }

    /**
     * Set TimeType value.
     *
     * @uses \EnumType\TrafficTime::valueIsValid()
     * @uses \EnumType\TrafficTime::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $timeType
     *
     * @return \StructType\TrafficDrawer
     */
    public function setTimeType($timeType = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\TrafficTime::valueIsValid($timeType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $timeType, implode(', ', \EnumType\TrafficTime::getValidValues())), __LINE__);
        }
        $this->TimeType = $timeType;

        return $this;
    }

    /**
     * Get DateAndTime value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\DateTimeType|null
     */
    public function getDateAndTime()
    {
        return isset($this->DateAndTime) ? $this->DateAndTime : null;
    }

    /**
     * Set DateAndTime value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\DateTimeType $dateAndTime
     *
     * @return \StructType\TrafficDrawer
     */
    public function setDateAndTime(\StructType\DateTimeType $dateAndTime = null)
    {
        if (is_null($dateAndTime) || (is_array($dateAndTime) && empty($dateAndTime))) {
            unset($this->DateAndTime);
        } else {
            $this->DateAndTime = $dateAndTime;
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
     * @return \StructType\TrafficDrawer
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
