<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfTenisKortuRezervasyonListesiResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfTenisKortuRezervasyonListesiResponse.
 */
class ArrayOfTenisKortuRezervasyonListesiResponse extends AbstractStructArrayBase
{
    /**
     * The TenisKortuRezervasyonListesiResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TenisKortuRezervasyonListesiResponse[]
     */
    public $TenisKortuRezervasyonListesiResponse;

    /**
     * Constructor method for ArrayOfTenisKortuRezervasyonListesiResponse.
     *
     * @uses ArrayOfTenisKortuRezervasyonListesiResponse::setTenisKortuRezervasyonListesiResponse()
     *
     * @param \StructType\TenisKortuRezervasyonListesiResponse[] $tenisKortuRezervasyonListesiResponse
     */
    public function __construct(array $tenisKortuRezervasyonListesiResponse = [])
    {
        $this
            ->setTenisKortuRezervasyonListesiResponse($tenisKortuRezervasyonListesiResponse);
    }

    /**
     * Get TenisKortuRezervasyonListesiResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse[]|null
     */
    public function getTenisKortuRezervasyonListesiResponse()
    {
        return isset($this->TenisKortuRezervasyonListesiResponse) ? $this->TenisKortuRezervasyonListesiResponse : null;
    }

    /**
     * Set TenisKortuRezervasyonListesiResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\TenisKortuRezervasyonListesiResponse[] $tenisKortuRezervasyonListesiResponse
     *
     * @return \ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse
     */
    public function setTenisKortuRezervasyonListesiResponse(array $tenisKortuRezervasyonListesiResponse = [])
    {
        foreach ($tenisKortuRezervasyonListesiResponse as $arrayOfTenisKortuRezervasyonListesiResponseTenisKortuRezervasyonListesiResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfTenisKortuRezervasyonListesiResponseTenisKortuRezervasyonListesiResponseItem instanceof \StructType\TenisKortuRezervasyonListesiResponse) {
                throw new \InvalidArgumentException(sprintf('The TenisKortuRezervasyonListesiResponse property can only contain items of \StructType\TenisKortuRezervasyonListesiResponse, "%s" given', is_object($arrayOfTenisKortuRezervasyonListesiResponseTenisKortuRezervasyonListesiResponseItem) ? get_class($arrayOfTenisKortuRezervasyonListesiResponseTenisKortuRezervasyonListesiResponseItem) : gettype($arrayOfTenisKortuRezervasyonListesiResponseTenisKortuRezervasyonListesiResponseItem)), __LINE__);
            }
        }
        if (is_null($tenisKortuRezervasyonListesiResponse) || (is_array($tenisKortuRezervasyonListesiResponse) && empty($tenisKortuRezervasyonListesiResponse))) {
            unset($this->TenisKortuRezervasyonListesiResponse);
        } else {
            $this->TenisKortuRezervasyonListesiResponse = $tenisKortuRezervasyonListesiResponse;
        }

        return $this;
    }

    /**
     * Add item to TenisKortuRezervasyonListesiResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\TenisKortuRezervasyonListesiResponse $item
     *
     * @return \ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse
     */
    public function addToTenisKortuRezervasyonListesiResponse(\StructType\TenisKortuRezervasyonListesiResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\TenisKortuRezervasyonListesiResponse) {
            throw new \InvalidArgumentException(sprintf('The TenisKortuRezervasyonListesiResponse property can only contain items of \StructType\TenisKortuRezervasyonListesiResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->TenisKortuRezervasyonListesiResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\TenisKortuRezervasyonListesiResponse|null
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
     * @return \StructType\TenisKortuRezervasyonListesiResponse|null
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
     * @return \StructType\TenisKortuRezervasyonListesiResponse|null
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
     * @return \StructType\TenisKortuRezervasyonListesiResponse|null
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
     * @return \StructType\TenisKortuRezervasyonListesiResponse|null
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
     * @return string TenisKortuRezervasyonListesiResponse
     */
    public function getAttributeName()
    {
        return 'TenisKortuRezervasyonListesiResponse';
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
     * @return \ArrayType\ArrayOfTenisKortuRezervasyonListesiResponse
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
