<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfTenisKortuListesiResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfTenisKortuListesiResponse.
 */
class ArrayOfTenisKortuListesiResponse extends AbstractStructArrayBase
{
    /**
     * The TenisKortuListesiResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TenisKortuListesiResponse[]
     */
    public $TenisKortuListesiResponse;

    /**
     * Constructor method for ArrayOfTenisKortuListesiResponse.
     *
     * @uses ArrayOfTenisKortuListesiResponse::setTenisKortuListesiResponse()
     *
     * @param \StructType\TenisKortuListesiResponse[] $tenisKortuListesiResponse
     */
    public function __construct(array $tenisKortuListesiResponse = [])
    {
        $this
            ->setTenisKortuListesiResponse($tenisKortuListesiResponse);
    }

    /**
     * Get TenisKortuListesiResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TenisKortuListesiResponse[]|null
     */
    public function getTenisKortuListesiResponse()
    {
        return isset($this->TenisKortuListesiResponse) ? $this->TenisKortuListesiResponse : null;
    }

    /**
     * Set TenisKortuListesiResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\TenisKortuListesiResponse[] $tenisKortuListesiResponse
     *
     * @return \ArrayType\ArrayOfTenisKortuListesiResponse
     */
    public function setTenisKortuListesiResponse(array $tenisKortuListesiResponse = [])
    {
        foreach ($tenisKortuListesiResponse as $arrayOfTenisKortuListesiResponseTenisKortuListesiResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfTenisKortuListesiResponseTenisKortuListesiResponseItem instanceof \StructType\TenisKortuListesiResponse) {
                throw new \InvalidArgumentException(sprintf('The TenisKortuListesiResponse property can only contain items of \StructType\TenisKortuListesiResponse, "%s" given', is_object($arrayOfTenisKortuListesiResponseTenisKortuListesiResponseItem) ? get_class($arrayOfTenisKortuListesiResponseTenisKortuListesiResponseItem) : gettype($arrayOfTenisKortuListesiResponseTenisKortuListesiResponseItem)), __LINE__);
            }
        }
        if (is_null($tenisKortuListesiResponse) || (is_array($tenisKortuListesiResponse) && empty($tenisKortuListesiResponse))) {
            unset($this->TenisKortuListesiResponse);
        } else {
            $this->TenisKortuListesiResponse = $tenisKortuListesiResponse;
        }

        return $this;
    }

    /**
     * Add item to TenisKortuListesiResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\TenisKortuListesiResponse $item
     *
     * @return \ArrayType\ArrayOfTenisKortuListesiResponse
     */
    public function addToTenisKortuListesiResponse(\StructType\TenisKortuListesiResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\TenisKortuListesiResponse) {
            throw new \InvalidArgumentException(sprintf('The TenisKortuListesiResponse property can only contain items of \StructType\TenisKortuListesiResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->TenisKortuListesiResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\TenisKortuListesiResponse|null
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
     * @return \StructType\TenisKortuListesiResponse|null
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
     * @return \StructType\TenisKortuListesiResponse|null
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
     * @return \StructType\TenisKortuListesiResponse|null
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
     * @return \StructType\TenisKortuListesiResponse|null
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
     * @return string TenisKortuListesiResponse
     */
    public function getAttributeName()
    {
        return 'TenisKortuListesiResponse';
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
     * @return \ArrayType\ArrayOfTenisKortuListesiResponse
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
