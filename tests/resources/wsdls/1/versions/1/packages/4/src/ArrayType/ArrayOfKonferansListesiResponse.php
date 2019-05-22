<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfKonferansListesiResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfKonferansListesiResponse.
 */
class ArrayOfKonferansListesiResponse extends AbstractStructArrayBase
{
    /**
     * The KonferansListesiResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KonferansListesiResponse[]
     */
    public $KonferansListesiResponse;

    /**
     * Constructor method for ArrayOfKonferansListesiResponse.
     *
     * @uses ArrayOfKonferansListesiResponse::setKonferansListesiResponse()
     *
     * @param \StructType\KonferansListesiResponse[] $konferansListesiResponse
     */
    public function __construct(array $konferansListesiResponse = [])
    {
        $this
            ->setKonferansListesiResponse($konferansListesiResponse);
    }

    /**
     * Get KonferansListesiResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KonferansListesiResponse[]|null
     */
    public function getKonferansListesiResponse()
    {
        return isset($this->KonferansListesiResponse) ? $this->KonferansListesiResponse : null;
    }

    /**
     * Set KonferansListesiResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KonferansListesiResponse[] $konferansListesiResponse
     *
     * @return \ArrayType\ArrayOfKonferansListesiResponse
     */
    public function setKonferansListesiResponse(array $konferansListesiResponse = [])
    {
        foreach ($konferansListesiResponse as $arrayOfKonferansListesiResponseKonferansListesiResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfKonferansListesiResponseKonferansListesiResponseItem instanceof \StructType\KonferansListesiResponse) {
                throw new \InvalidArgumentException(sprintf('The KonferansListesiResponse property can only contain items of \StructType\KonferansListesiResponse, "%s" given', is_object($arrayOfKonferansListesiResponseKonferansListesiResponseItem) ? get_class($arrayOfKonferansListesiResponseKonferansListesiResponseItem) : gettype($arrayOfKonferansListesiResponseKonferansListesiResponseItem)), __LINE__);
            }
        }
        if (is_null($konferansListesiResponse) || (is_array($konferansListesiResponse) && empty($konferansListesiResponse))) {
            unset($this->KonferansListesiResponse);
        } else {
            $this->KonferansListesiResponse = $konferansListesiResponse;
        }

        return $this;
    }

    /**
     * Add item to KonferansListesiResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KonferansListesiResponse $item
     *
     * @return \ArrayType\ArrayOfKonferansListesiResponse
     */
    public function addToKonferansListesiResponse(\StructType\KonferansListesiResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\KonferansListesiResponse) {
            throw new \InvalidArgumentException(sprintf('The KonferansListesiResponse property can only contain items of \StructType\KonferansListesiResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->KonferansListesiResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\KonferansListesiResponse|null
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
     * @return \StructType\KonferansListesiResponse|null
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
     * @return \StructType\KonferansListesiResponse|null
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
     * @return \StructType\KonferansListesiResponse|null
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
     * @return \StructType\KonferansListesiResponse|null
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
     * @return string KonferansListesiResponse
     */
    public function getAttributeName()
    {
        return 'KonferansListesiResponse';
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
     * @return \ArrayType\ArrayOfKonferansListesiResponse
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
