<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfGetPersonelWithSayfalamaResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfGetPersonelWithSayfalamaResponse.
 */
class ArrayOfGetPersonelWithSayfalamaResponse extends AbstractStructArrayBase
{
    /**
     * The GetPersonelWithSayfalamaResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GetPersonelWithSayfalamaResponse[]
     */
    public $GetPersonelWithSayfalamaResponse;

    /**
     * Constructor method for ArrayOfGetPersonelWithSayfalamaResponse.
     *
     * @uses ArrayOfGetPersonelWithSayfalamaResponse::setGetPersonelWithSayfalamaResponse()
     *
     * @param \StructType\GetPersonelWithSayfalamaResponse[] $getPersonelWithSayfalamaResponse
     */
    public function __construct(array $getPersonelWithSayfalamaResponse = [])
    {
        $this
            ->setGetPersonelWithSayfalamaResponse($getPersonelWithSayfalamaResponse);
    }

    /**
     * Get GetPersonelWithSayfalamaResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GetPersonelWithSayfalamaResponse[]|null
     */
    public function getGetPersonelWithSayfalamaResponse()
    {
        return isset($this->GetPersonelWithSayfalamaResponse) ? $this->GetPersonelWithSayfalamaResponse : null;
    }

    /**
     * Set GetPersonelWithSayfalamaResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GetPersonelWithSayfalamaResponse[] $getPersonelWithSayfalamaResponse
     *
     * @return \ArrayType\ArrayOfGetPersonelWithSayfalamaResponse
     */
    public function setGetPersonelWithSayfalamaResponse(array $getPersonelWithSayfalamaResponse = [])
    {
        foreach ($getPersonelWithSayfalamaResponse as $arrayOfGetPersonelWithSayfalamaResponseGetPersonelWithSayfalamaResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfGetPersonelWithSayfalamaResponseGetPersonelWithSayfalamaResponseItem instanceof \StructType\GetPersonelWithSayfalamaResponse) {
                throw new \InvalidArgumentException(sprintf('The GetPersonelWithSayfalamaResponse property can only contain items of \StructType\GetPersonelWithSayfalamaResponse, "%s" given', is_object($arrayOfGetPersonelWithSayfalamaResponseGetPersonelWithSayfalamaResponseItem) ? get_class($arrayOfGetPersonelWithSayfalamaResponseGetPersonelWithSayfalamaResponseItem) : gettype($arrayOfGetPersonelWithSayfalamaResponseGetPersonelWithSayfalamaResponseItem)), __LINE__);
            }
        }
        if (is_null($getPersonelWithSayfalamaResponse) || (is_array($getPersonelWithSayfalamaResponse) && empty($getPersonelWithSayfalamaResponse))) {
            unset($this->GetPersonelWithSayfalamaResponse);
        } else {
            $this->GetPersonelWithSayfalamaResponse = $getPersonelWithSayfalamaResponse;
        }

        return $this;
    }

    /**
     * Add item to GetPersonelWithSayfalamaResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GetPersonelWithSayfalamaResponse $item
     *
     * @return \ArrayType\ArrayOfGetPersonelWithSayfalamaResponse
     */
    public function addToGetPersonelWithSayfalamaResponse(\StructType\GetPersonelWithSayfalamaResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\GetPersonelWithSayfalamaResponse) {
            throw new \InvalidArgumentException(sprintf('The GetPersonelWithSayfalamaResponse property can only contain items of \StructType\GetPersonelWithSayfalamaResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->GetPersonelWithSayfalamaResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\GetPersonelWithSayfalamaResponse|null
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
     * @return \StructType\GetPersonelWithSayfalamaResponse|null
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
     * @return \StructType\GetPersonelWithSayfalamaResponse|null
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
     * @return \StructType\GetPersonelWithSayfalamaResponse|null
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
     * @return \StructType\GetPersonelWithSayfalamaResponse|null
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
     * @return string GetPersonelWithSayfalamaResponse
     */
    public function getAttributeName()
    {
        return 'GetPersonelWithSayfalamaResponse';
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
     * @return \ArrayType\ArrayOfGetPersonelWithSayfalamaResponse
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
