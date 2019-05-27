<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfArrayOfWeatherAlertEvent ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfArrayOfWeatherAlertEvent.
 */
class ArrayOfArrayOfWeatherAlertEvent extends AbstractStructArrayBase
{
    /**
     * The ArrayOfWeatherAlertEvent
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfWeatherAlertEvent[]
     */
    public $ArrayOfWeatherAlertEvent;

    /**
     * Constructor method for ArrayOfArrayOfWeatherAlertEvent.
     *
     * @uses ArrayOfArrayOfWeatherAlertEvent::setArrayOfWeatherAlertEvent()
     *
     * @param \ArrayType\ArrayOfWeatherAlertEvent[] $arrayOfWeatherAlertEvent
     */
    public function __construct(array $arrayOfWeatherAlertEvent = [])
    {
        $this
            ->setArrayOfWeatherAlertEvent($arrayOfWeatherAlertEvent);
    }

    /**
     * Get ArrayOfWeatherAlertEvent value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfWeatherAlertEvent[]|null
     */
    public function getArrayOfWeatherAlertEvent()
    {
        return isset($this->ArrayOfWeatherAlertEvent) ? $this->ArrayOfWeatherAlertEvent : null;
    }

    /**
     * Set ArrayOfWeatherAlertEvent value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \ArrayType\ArrayOfWeatherAlertEvent[] $arrayOfWeatherAlertEvent
     *
     * @return \ArrayType\ArrayOfArrayOfWeatherAlertEvent
     */
    public function setArrayOfWeatherAlertEvent(array $arrayOfWeatherAlertEvent = [])
    {
        foreach ($arrayOfWeatherAlertEvent as $arrayOfArrayOfWeatherAlertEventArrayOfWeatherAlertEventItem) {
            // validation for constraint: itemType
            if (!$arrayOfArrayOfWeatherAlertEventArrayOfWeatherAlertEventItem instanceof \ArrayType\ArrayOfWeatherAlertEvent) {
                throw new \InvalidArgumentException(sprintf('The ArrayOfWeatherAlertEvent property can only contain items of \ArrayType\ArrayOfWeatherAlertEvent, "%s" given', is_object($arrayOfArrayOfWeatherAlertEventArrayOfWeatherAlertEventItem) ? get_class($arrayOfArrayOfWeatherAlertEventArrayOfWeatherAlertEventItem) : gettype($arrayOfArrayOfWeatherAlertEventArrayOfWeatherAlertEventItem)), __LINE__);
            }
        }
        if (is_null($arrayOfWeatherAlertEvent) || (is_array($arrayOfWeatherAlertEvent) && empty($arrayOfWeatherAlertEvent))) {
            unset($this->ArrayOfWeatherAlertEvent);
        } else {
            $this->ArrayOfWeatherAlertEvent = $arrayOfWeatherAlertEvent;
        }

        return $this;
    }

    /**
     * Add item to ArrayOfWeatherAlertEvent value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \ArrayType\ArrayOfWeatherAlertEvent $item
     *
     * @return \ArrayType\ArrayOfArrayOfWeatherAlertEvent
     */
    public function addToArrayOfWeatherAlertEvent(\ArrayType\ArrayOfWeatherAlertEvent $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \ArrayType\ArrayOfWeatherAlertEvent) {
            throw new \InvalidArgumentException(sprintf('The ArrayOfWeatherAlertEvent property can only contain items of \ArrayType\ArrayOfWeatherAlertEvent, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->ArrayOfWeatherAlertEvent[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \ArrayType\ArrayOfWeatherAlertEvent|null
     */
    public function current()
    {
        return parent::current();
    }

    /**
     * Returns the indexed element.
     *
     * @see AbstractStructArrayBase::item()
     *
     * @param int $index
     *
     * @return \ArrayType\ArrayOfWeatherAlertEvent|null
     */
    public function item($index)
    {
        return parent::item($index);
    }

    /**
     * Returns the first element.
     *
     * @see AbstractStructArrayBase::first()
     *
     * @return \ArrayType\ArrayOfWeatherAlertEvent|null
     */
    public function first()
    {
        return parent::first();
    }

    /**
     * Returns the last element.
     *
     * @see AbstractStructArrayBase::last()
     *
     * @return \ArrayType\ArrayOfWeatherAlertEvent|null
     */
    public function last()
    {
        return parent::last();
    }

    /**
     * Returns the element at the offset.
     *
     * @see AbstractStructArrayBase::offsetGet()
     *
     * @param int $offset
     *
     * @return \ArrayType\ArrayOfWeatherAlertEvent|null
     */
    public function offsetGet($offset)
    {
        return parent::offsetGet($offset);
    }

    /**
     * Returns the attribute name.
     *
     * @see AbstractStructArrayBase::getAttributeName()
     *
     * @return string ArrayOfWeatherAlertEvent
     */
    public function getAttributeName()
    {
        return 'ArrayOfWeatherAlertEvent';
    }

    /**
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructArrayBase::__set_state()
     *
     * @uses AbstractStructArrayBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \ArrayType\ArrayOfArrayOfWeatherAlertEvent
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
