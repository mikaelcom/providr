<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfWebSiteleriResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfWebSiteleriResponse.
 */
class ArrayOfWebSiteleriResponse extends AbstractStructArrayBase
{
    /**
     * The WebSiteleriResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\WebSiteleriResponse[]
     */
    public $WebSiteleriResponse;

    /**
     * Constructor method for ArrayOfWebSiteleriResponse.
     *
     * @uses ArrayOfWebSiteleriResponse::setWebSiteleriResponse()
     *
     * @param \StructType\WebSiteleriResponse[] $webSiteleriResponse
     */
    public function __construct(array $webSiteleriResponse = [])
    {
        $this
            ->setWebSiteleriResponse($webSiteleriResponse);
    }

    /**
     * Get WebSiteleriResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\WebSiteleriResponse[]|null
     */
    public function getWebSiteleriResponse()
    {
        return isset($this->WebSiteleriResponse) ? $this->WebSiteleriResponse : null;
    }

    /**
     * Set WebSiteleriResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\WebSiteleriResponse[] $webSiteleriResponse
     *
     * @return \ArrayType\ArrayOfWebSiteleriResponse
     */
    public function setWebSiteleriResponse(array $webSiteleriResponse = [])
    {
        foreach ($webSiteleriResponse as $arrayOfWebSiteleriResponseWebSiteleriResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfWebSiteleriResponseWebSiteleriResponseItem instanceof \StructType\WebSiteleriResponse) {
                throw new \InvalidArgumentException(sprintf('The WebSiteleriResponse property can only contain items of \StructType\WebSiteleriResponse, "%s" given', is_object($arrayOfWebSiteleriResponseWebSiteleriResponseItem) ? get_class($arrayOfWebSiteleriResponseWebSiteleriResponseItem) : gettype($arrayOfWebSiteleriResponseWebSiteleriResponseItem)), __LINE__);
            }
        }
        if (is_null($webSiteleriResponse) || (is_array($webSiteleriResponse) && empty($webSiteleriResponse))) {
            unset($this->WebSiteleriResponse);
        } else {
            $this->WebSiteleriResponse = $webSiteleriResponse;
        }

        return $this;
    }

    /**
     * Add item to WebSiteleriResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\WebSiteleriResponse $item
     *
     * @return \ArrayType\ArrayOfWebSiteleriResponse
     */
    public function addToWebSiteleriResponse(\StructType\WebSiteleriResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\WebSiteleriResponse) {
            throw new \InvalidArgumentException(sprintf('The WebSiteleriResponse property can only contain items of \StructType\WebSiteleriResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->WebSiteleriResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\WebSiteleriResponse|null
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
     * @return \StructType\WebSiteleriResponse|null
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
     * @return \StructType\WebSiteleriResponse|null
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
     * @return \StructType\WebSiteleriResponse|null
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
     * @return \StructType\WebSiteleriResponse|null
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
     * @return string WebSiteleriResponse
     */
    public function getAttributeName()
    {
        return 'WebSiteleriResponse';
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
     * @return \ArrayType\ArrayOfWebSiteleriResponse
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
