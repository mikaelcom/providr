<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfCihazlarResponse ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfCihazlarResponse.
 */
class ArrayOfCihazlarResponse extends AbstractStructArrayBase
{
    /**
     * The CihazlarResponse
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CihazlarResponse[]
     */
    public $CihazlarResponse;

    /**
     * Constructor method for ArrayOfCihazlarResponse.
     *
     * @uses ArrayOfCihazlarResponse::setCihazlarResponse()
     *
     * @param \StructType\CihazlarResponse[] $cihazlarResponse
     */
    public function __construct(array $cihazlarResponse = [])
    {
        $this
            ->setCihazlarResponse($cihazlarResponse);
    }

    /**
     * Get CihazlarResponse value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CihazlarResponse[]|null
     */
    public function getCihazlarResponse()
    {
        return isset($this->CihazlarResponse) ? $this->CihazlarResponse : null;
    }

    /**
     * Set CihazlarResponse value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\CihazlarResponse[] $cihazlarResponse
     *
     * @return \ArrayType\ArrayOfCihazlarResponse
     */
    public function setCihazlarResponse(array $cihazlarResponse = [])
    {
        foreach ($cihazlarResponse as $arrayOfCihazlarResponseCihazlarResponseItem) {
            // validation for constraint: itemType
            if (!$arrayOfCihazlarResponseCihazlarResponseItem instanceof \StructType\CihazlarResponse) {
                throw new \InvalidArgumentException(sprintf('The CihazlarResponse property can only contain items of \StructType\CihazlarResponse, "%s" given', is_object($arrayOfCihazlarResponseCihazlarResponseItem) ? get_class($arrayOfCihazlarResponseCihazlarResponseItem) : gettype($arrayOfCihazlarResponseCihazlarResponseItem)), __LINE__);
            }
        }
        if (is_null($cihazlarResponse) || (is_array($cihazlarResponse) && empty($cihazlarResponse))) {
            unset($this->CihazlarResponse);
        } else {
            $this->CihazlarResponse = $cihazlarResponse;
        }

        return $this;
    }

    /**
     * Add item to CihazlarResponse value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\CihazlarResponse $item
     *
     * @return \ArrayType\ArrayOfCihazlarResponse
     */
    public function addToCihazlarResponse(\StructType\CihazlarResponse $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\CihazlarResponse) {
            throw new \InvalidArgumentException(sprintf('The CihazlarResponse property can only contain items of \StructType\CihazlarResponse, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->CihazlarResponse[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\CihazlarResponse|null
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
     * @return \StructType\CihazlarResponse|null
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
     * @return \StructType\CihazlarResponse|null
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
     * @return \StructType\CihazlarResponse|null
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
     * @return \StructType\CihazlarResponse|null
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
     * @return string CihazlarResponse
     */
    public function getAttributeName()
    {
        return 'CihazlarResponse';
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
     * @return \ArrayType\ArrayOfCihazlarResponse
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
