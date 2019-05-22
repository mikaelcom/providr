<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfBirimDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfBirimDVO.
 */
class ArrayOfBirimDVO extends AbstractStructArrayBase
{
    /**
     * The BirimDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\BirimDVO[]
     */
    public $BirimDVO;

    /**
     * Constructor method for ArrayOfBirimDVO.
     *
     * @uses ArrayOfBirimDVO::setBirimDVO()
     *
     * @param \StructType\BirimDVO[] $birimDVO
     */
    public function __construct(array $birimDVO = [])
    {
        $this
            ->setBirimDVO($birimDVO);
    }

    /**
     * Get BirimDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\BirimDVO[]|null
     */
    public function getBirimDVO()
    {
        return isset($this->BirimDVO) ? $this->BirimDVO : null;
    }

    /**
     * Set BirimDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\BirimDVO[] $birimDVO
     *
     * @return \ArrayType\ArrayOfBirimDVO
     */
    public function setBirimDVO(array $birimDVO = [])
    {
        foreach ($birimDVO as $arrayOfBirimDVOBirimDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfBirimDVOBirimDVOItem instanceof \StructType\BirimDVO) {
                throw new \InvalidArgumentException(sprintf('The BirimDVO property can only contain items of \StructType\BirimDVO, "%s" given', is_object($arrayOfBirimDVOBirimDVOItem) ? get_class($arrayOfBirimDVOBirimDVOItem) : gettype($arrayOfBirimDVOBirimDVOItem)), __LINE__);
            }
        }
        if (is_null($birimDVO) || (is_array($birimDVO) && empty($birimDVO))) {
            unset($this->BirimDVO);
        } else {
            $this->BirimDVO = $birimDVO;
        }

        return $this;
    }

    /**
     * Add item to BirimDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\BirimDVO $item
     *
     * @return \ArrayType\ArrayOfBirimDVO
     */
    public function addToBirimDVO(\StructType\BirimDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\BirimDVO) {
            throw new \InvalidArgumentException(sprintf('The BirimDVO property can only contain items of \StructType\BirimDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->BirimDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\BirimDVO|null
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
     * @return \StructType\BirimDVO|null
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
     * @return \StructType\BirimDVO|null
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
     * @return \StructType\BirimDVO|null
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
     * @return \StructType\BirimDVO|null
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
     * @return string BirimDVO
     */
    public function getAttributeName()
    {
        return 'BirimDVO';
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
     * @return \ArrayType\ArrayOfBirimDVO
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
