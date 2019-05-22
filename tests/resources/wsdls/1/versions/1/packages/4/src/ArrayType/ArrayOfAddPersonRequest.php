<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfAddPersonRequest ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfAddPersonRequest.
 */
class ArrayOfAddPersonRequest extends AbstractStructArrayBase
{
    /**
     * The AddPersonRequest
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\AddPersonRequest[]
     */
    public $AddPersonRequest;

    /**
     * Constructor method for ArrayOfAddPersonRequest.
     *
     * @uses ArrayOfAddPersonRequest::setAddPersonRequest()
     *
     * @param \StructType\AddPersonRequest[] $addPersonRequest
     */
    public function __construct(array $addPersonRequest = [])
    {
        $this
            ->setAddPersonRequest($addPersonRequest);
    }

    /**
     * Get AddPersonRequest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\AddPersonRequest[]|null
     */
    public function getAddPersonRequest()
    {
        return isset($this->AddPersonRequest) ? $this->AddPersonRequest : null;
    }

    /**
     * Set AddPersonRequest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\AddPersonRequest[] $addPersonRequest
     *
     * @return \ArrayType\ArrayOfAddPersonRequest
     */
    public function setAddPersonRequest(array $addPersonRequest = [])
    {
        foreach ($addPersonRequest as $arrayOfAddPersonRequestAddPersonRequestItem) {
            // validation for constraint: itemType
            if (!$arrayOfAddPersonRequestAddPersonRequestItem instanceof \StructType\AddPersonRequest) {
                throw new \InvalidArgumentException(sprintf('The AddPersonRequest property can only contain items of \StructType\AddPersonRequest, "%s" given', is_object($arrayOfAddPersonRequestAddPersonRequestItem) ? get_class($arrayOfAddPersonRequestAddPersonRequestItem) : gettype($arrayOfAddPersonRequestAddPersonRequestItem)), __LINE__);
            }
        }
        if (is_null($addPersonRequest) || (is_array($addPersonRequest) && empty($addPersonRequest))) {
            unset($this->AddPersonRequest);
        } else {
            $this->AddPersonRequest = $addPersonRequest;
        }

        return $this;
    }

    /**
     * Add item to AddPersonRequest value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\AddPersonRequest $item
     *
     * @return \ArrayType\ArrayOfAddPersonRequest
     */
    public function addToAddPersonRequest(\StructType\AddPersonRequest $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\AddPersonRequest) {
            throw new \InvalidArgumentException(sprintf('The AddPersonRequest property can only contain items of \StructType\AddPersonRequest, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->AddPersonRequest[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\AddPersonRequest|null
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
     * @return \StructType\AddPersonRequest|null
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
     * @return \StructType\AddPersonRequest|null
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
     * @return \StructType\AddPersonRequest|null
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
     * @return \StructType\AddPersonRequest|null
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
     * @return string AddPersonRequest
     */
    public function getAttributeName()
    {
        return 'AddPersonRequest';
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
     * @return \ArrayType\ArrayOfAddPersonRequest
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
