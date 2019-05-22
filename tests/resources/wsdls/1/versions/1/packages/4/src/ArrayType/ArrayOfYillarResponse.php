<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfYillarResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfYillarResponse.
 */
class ArrayOfYillarResponse extends AbstractStructArrayBase
{
    /**
     * The YillarResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\YillarResponse[]
     */
    public $YillarResponse;

    /**
     * Constructor method for ArrayOfYillarResponse.
     *
     * @uses ArrayOfYillarResponse::setYillarResponse()
     *
     * @param \StructType\YillarResponse[] $yillarResponse
     */
    public function __construct(array $yillarResponse = [])
    {
        $this
            ->setYillarResponse($yillarResponse);
    }

    /**
     * Get YillarResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\YillarResponse[]|null
     */
    public function getYillarResponse()
    {
        return isset($this->YillarResponse) ? $this->YillarResponse : null;
    }

    /**
     * Set YillarResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\YillarResponse[] $yillarResponse
     *
     * @return \ArrayType\ArrayOfYillarResponse
     */
    public function setYillarResponse(array $yillarResponse = [])
    {
        foreach ($yillarResponse as $arrayOfYillarResponseYillarResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfYillarResponseYillarResponseItem instanceof \StructType\YillarResponse) {
                throw new \InvalidArgumentException(sprintf('The YillarResponse property can only contain items of \StructType\YillarResponse, "%s" given', is_object($arrayOfYillarResponseYillarResponseItem) ? get_class($arrayOfYillarResponseYillarResponseItem) : gettype($arrayOfYillarResponseYillarResponseItem)), __LINE__);
            }
        }
        if (is_null($yillarResponse) || (is_array($yillarResponse) && empty($yillarResponse))) {
            unset($this->YillarResponse);
        } else {
            $this->YillarResponse = $yillarResponse;
        }

        return $this;
    }

    /**
     * Add item to YillarResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\YillarResponse $item
     *
     * @return \ArrayType\ArrayOfYillarResponse
     */
    public function addToYillarResponse(\StructType\YillarResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\YillarResponse) {
            throw new \InvalidArgumentException(sprintf('The YillarResponse property can only contain items of \StructType\YillarResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->YillarResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\YillarResponse|null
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
     * @return \StructType\YillarResponse|null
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
     * @return \StructType\YillarResponse|null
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
     * @return \StructType\YillarResponse|null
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
     * @return \StructType\YillarResponse|null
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
     * @return string YillarResponse
     */
    public function getAttributeName()
    {
        return 'YillarResponse';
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
     * @return \ArrayType\ArrayOfYillarResponse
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
