<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfHaliSahaRezervasyonListesiResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfHaliSahaRezervasyonListesiResponse.
 */
class ArrayOfHaliSahaRezervasyonListesiResponse extends AbstractStructArrayBase
{
    /**
     * The HaliSahaRezervasyonListesiResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\HaliSahaRezervasyonListesiResponse[]
     */
    public $HaliSahaRezervasyonListesiResponse;

    /**
     * Constructor method for ArrayOfHaliSahaRezervasyonListesiResponse.
     *
     * @uses ArrayOfHaliSahaRezervasyonListesiResponse::setHaliSahaRezervasyonListesiResponse()
     *
     * @param \StructType\HaliSahaRezervasyonListesiResponse[] $haliSahaRezervasyonListesiResponse
     */
    public function __construct(array $haliSahaRezervasyonListesiResponse = [])
    {
        $this
            ->setHaliSahaRezervasyonListesiResponse($haliSahaRezervasyonListesiResponse);
    }

    /**
     * Get HaliSahaRezervasyonListesiResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\HaliSahaRezervasyonListesiResponse[]|null
     */
    public function getHaliSahaRezervasyonListesiResponse()
    {
        return isset($this->HaliSahaRezervasyonListesiResponse) ? $this->HaliSahaRezervasyonListesiResponse : null;
    }

    /**
     * Set HaliSahaRezervasyonListesiResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\HaliSahaRezervasyonListesiResponse[] $haliSahaRezervasyonListesiResponse
     *
     * @return \ArrayType\ArrayOfHaliSahaRezervasyonListesiResponse
     */
    public function setHaliSahaRezervasyonListesiResponse(array $haliSahaRezervasyonListesiResponse = [])
    {
        foreach ($haliSahaRezervasyonListesiResponse as $arrayOfHaliSahaRezervasyonListesiResponseHaliSahaRezervasyonListesiResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfHaliSahaRezervasyonListesiResponseHaliSahaRezervasyonListesiResponseItem instanceof \StructType\HaliSahaRezervasyonListesiResponse) {
                throw new \InvalidArgumentException(sprintf('The HaliSahaRezervasyonListesiResponse property can only contain items of \StructType\HaliSahaRezervasyonListesiResponse, "%s" given', is_object($arrayOfHaliSahaRezervasyonListesiResponseHaliSahaRezervasyonListesiResponseItem) ? get_class($arrayOfHaliSahaRezervasyonListesiResponseHaliSahaRezervasyonListesiResponseItem) : gettype($arrayOfHaliSahaRezervasyonListesiResponseHaliSahaRezervasyonListesiResponseItem)), __LINE__);
            }
        }
        if (is_null($haliSahaRezervasyonListesiResponse) || (is_array($haliSahaRezervasyonListesiResponse) && empty($haliSahaRezervasyonListesiResponse))) {
            unset($this->HaliSahaRezervasyonListesiResponse);
        } else {
            $this->HaliSahaRezervasyonListesiResponse = $haliSahaRezervasyonListesiResponse;
        }

        return $this;
    }

    /**
     * Add item to HaliSahaRezervasyonListesiResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\HaliSahaRezervasyonListesiResponse $item
     *
     * @return \ArrayType\ArrayOfHaliSahaRezervasyonListesiResponse
     */
    public function addToHaliSahaRezervasyonListesiResponse(\StructType\HaliSahaRezervasyonListesiResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\HaliSahaRezervasyonListesiResponse) {
            throw new \InvalidArgumentException(sprintf('The HaliSahaRezervasyonListesiResponse property can only contain items of \StructType\HaliSahaRezervasyonListesiResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->HaliSahaRezervasyonListesiResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\HaliSahaRezervasyonListesiResponse|null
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
     * @return \StructType\HaliSahaRezervasyonListesiResponse|null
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
     * @return \StructType\HaliSahaRezervasyonListesiResponse|null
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
     * @return \StructType\HaliSahaRezervasyonListesiResponse|null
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
     * @return \StructType\HaliSahaRezervasyonListesiResponse|null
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
     * @return string HaliSahaRezervasyonListesiResponse
     */
    public function getAttributeName()
    {
        return 'HaliSahaRezervasyonListesiResponse';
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
     * @return \ArrayType\ArrayOfHaliSahaRezervasyonListesiResponse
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
