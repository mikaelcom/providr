<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfKullaniciKartlariResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfKullaniciKartlariResponse.
 */
class ArrayOfKullaniciKartlariResponse extends AbstractStructArrayBase
{
    /**
     * The KullaniciKartlariResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KullaniciKartlariResponse[]
     */
    public $KullaniciKartlariResponse;

    /**
     * Constructor method for ArrayOfKullaniciKartlariResponse.
     *
     * @uses ArrayOfKullaniciKartlariResponse::setKullaniciKartlariResponse()
     *
     * @param \StructType\KullaniciKartlariResponse[] $kullaniciKartlariResponse
     */
    public function __construct(array $kullaniciKartlariResponse = [])
    {
        $this
            ->setKullaniciKartlariResponse($kullaniciKartlariResponse);
    }

    /**
     * Get KullaniciKartlariResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KullaniciKartlariResponse[]|null
     */
    public function getKullaniciKartlariResponse()
    {
        return isset($this->KullaniciKartlariResponse) ? $this->KullaniciKartlariResponse : null;
    }

    /**
     * Set KullaniciKartlariResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KullaniciKartlariResponse[] $kullaniciKartlariResponse
     *
     * @return \ArrayType\ArrayOfKullaniciKartlariResponse
     */
    public function setKullaniciKartlariResponse(array $kullaniciKartlariResponse = [])
    {
        foreach ($kullaniciKartlariResponse as $arrayOfKullaniciKartlariResponseKullaniciKartlariResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfKullaniciKartlariResponseKullaniciKartlariResponseItem instanceof \StructType\KullaniciKartlariResponse) {
                throw new \InvalidArgumentException(sprintf('The KullaniciKartlariResponse property can only contain items of \StructType\KullaniciKartlariResponse, "%s" given', is_object($arrayOfKullaniciKartlariResponseKullaniciKartlariResponseItem) ? get_class($arrayOfKullaniciKartlariResponseKullaniciKartlariResponseItem) : gettype($arrayOfKullaniciKartlariResponseKullaniciKartlariResponseItem)), __LINE__);
            }
        }
        if (is_null($kullaniciKartlariResponse) || (is_array($kullaniciKartlariResponse) && empty($kullaniciKartlariResponse))) {
            unset($this->KullaniciKartlariResponse);
        } else {
            $this->KullaniciKartlariResponse = $kullaniciKartlariResponse;
        }

        return $this;
    }

    /**
     * Add item to KullaniciKartlariResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KullaniciKartlariResponse $item
     *
     * @return \ArrayType\ArrayOfKullaniciKartlariResponse
     */
    public function addToKullaniciKartlariResponse(\StructType\KullaniciKartlariResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\KullaniciKartlariResponse) {
            throw new \InvalidArgumentException(sprintf('The KullaniciKartlariResponse property can only contain items of \StructType\KullaniciKartlariResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->KullaniciKartlariResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\KullaniciKartlariResponse|null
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
     * @return \StructType\KullaniciKartlariResponse|null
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
     * @return \StructType\KullaniciKartlariResponse|null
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
     * @return \StructType\KullaniciKartlariResponse|null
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
     * @return \StructType\KullaniciKartlariResponse|null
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
     * @return string KullaniciKartlariResponse
     */
    public function getAttributeName()
    {
        return 'KullaniciKartlariResponse';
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
     * @return \ArrayType\ArrayOfKullaniciKartlariResponse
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
