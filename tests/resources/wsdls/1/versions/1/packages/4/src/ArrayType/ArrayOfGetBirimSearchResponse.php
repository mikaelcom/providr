<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfGetBirimSearchResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfGetBirimSearchResponse.
 */
class ArrayOfGetBirimSearchResponse extends AbstractStructArrayBase
{
    /**
     * The GetBirimSearchResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GetBirimSearchResponse[]
     */
    public $GetBirimSearchResponse;

    /**
     * Constructor method for ArrayOfGetBirimSearchResponse.
     *
     * @uses ArrayOfGetBirimSearchResponse::setGetBirimSearchResponse()
     *
     * @param \StructType\GetBirimSearchResponse[] $getBirimSearchResponse
     */
    public function __construct(array $getBirimSearchResponse = [])
    {
        $this
            ->setGetBirimSearchResponse($getBirimSearchResponse);
    }

    /**
     * Get GetBirimSearchResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GetBirimSearchResponse[]|null
     */
    public function getGetBirimSearchResponse()
    {
        return isset($this->GetBirimSearchResponse) ? $this->GetBirimSearchResponse : null;
    }

    /**
     * Set GetBirimSearchResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GetBirimSearchResponse[] $getBirimSearchResponse
     *
     * @return \ArrayType\ArrayOfGetBirimSearchResponse
     */
    public function setGetBirimSearchResponse(array $getBirimSearchResponse = [])
    {
        foreach ($getBirimSearchResponse as $arrayOfGetBirimSearchResponseGetBirimSearchResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfGetBirimSearchResponseGetBirimSearchResponseItem instanceof \StructType\GetBirimSearchResponse) {
                throw new \InvalidArgumentException(sprintf('The GetBirimSearchResponse property can only contain items of \StructType\GetBirimSearchResponse, "%s" given', is_object($arrayOfGetBirimSearchResponseGetBirimSearchResponseItem) ? get_class($arrayOfGetBirimSearchResponseGetBirimSearchResponseItem) : gettype($arrayOfGetBirimSearchResponseGetBirimSearchResponseItem)), __LINE__);
            }
        }
        if (is_null($getBirimSearchResponse) || (is_array($getBirimSearchResponse) && empty($getBirimSearchResponse))) {
            unset($this->GetBirimSearchResponse);
        } else {
            $this->GetBirimSearchResponse = $getBirimSearchResponse;
        }

        return $this;
    }

    /**
     * Add item to GetBirimSearchResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GetBirimSearchResponse $item
     *
     * @return \ArrayType\ArrayOfGetBirimSearchResponse
     */
    public function addToGetBirimSearchResponse(\StructType\GetBirimSearchResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\GetBirimSearchResponse) {
            throw new \InvalidArgumentException(sprintf('The GetBirimSearchResponse property can only contain items of \StructType\GetBirimSearchResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->GetBirimSearchResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\GetBirimSearchResponse|null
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
     * @return \StructType\GetBirimSearchResponse|null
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
     * @return \StructType\GetBirimSearchResponse|null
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
     * @return \StructType\GetBirimSearchResponse|null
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
     * @return \StructType\GetBirimSearchResponse|null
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
     * @return string GetBirimSearchResponse
     */
    public function getAttributeName()
    {
        return 'GetBirimSearchResponse';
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
     * @return \ArrayType\ArrayOfGetBirimSearchResponse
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
