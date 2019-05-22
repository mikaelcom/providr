<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfBirimTipleriDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfBirimTipleriDVO.
 */
class ArrayOfBirimTipleriDVO extends AbstractStructArrayBase
{
    /**
     * The BirimTipleriDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\BirimTipleriDVO[]
     */
    public $BirimTipleriDVO;

    /**
     * Constructor method for ArrayOfBirimTipleriDVO.
     *
     * @uses ArrayOfBirimTipleriDVO::setBirimTipleriDVO()
     *
     * @param \StructType\BirimTipleriDVO[] $birimTipleriDVO
     */
    public function __construct(array $birimTipleriDVO = [])
    {
        $this
            ->setBirimTipleriDVO($birimTipleriDVO);
    }

    /**
     * Get BirimTipleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\BirimTipleriDVO[]|null
     */
    public function getBirimTipleriDVO()
    {
        return isset($this->BirimTipleriDVO) ? $this->BirimTipleriDVO : null;
    }

    /**
     * Set BirimTipleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\BirimTipleriDVO[] $birimTipleriDVO
     *
     * @return \ArrayType\ArrayOfBirimTipleriDVO
     */
    public function setBirimTipleriDVO(array $birimTipleriDVO = [])
    {
        foreach ($birimTipleriDVO as $arrayOfBirimTipleriDVOBirimTipleriDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfBirimTipleriDVOBirimTipleriDVOItem instanceof \StructType\BirimTipleriDVO) {
                throw new \InvalidArgumentException(sprintf('The BirimTipleriDVO property can only contain items of \StructType\BirimTipleriDVO, "%s" given', is_object($arrayOfBirimTipleriDVOBirimTipleriDVOItem) ? get_class($arrayOfBirimTipleriDVOBirimTipleriDVOItem) : gettype($arrayOfBirimTipleriDVOBirimTipleriDVOItem)), __LINE__);
            }
        }
        if (is_null($birimTipleriDVO) || (is_array($birimTipleriDVO) && empty($birimTipleriDVO))) {
            unset($this->BirimTipleriDVO);
        } else {
            $this->BirimTipleriDVO = $birimTipleriDVO;
        }

        return $this;
    }

    /**
     * Add item to BirimTipleriDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\BirimTipleriDVO $item
     *
     * @return \ArrayType\ArrayOfBirimTipleriDVO
     */
    public function addToBirimTipleriDVO(\StructType\BirimTipleriDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\BirimTipleriDVO) {
            throw new \InvalidArgumentException(sprintf('The BirimTipleriDVO property can only contain items of \StructType\BirimTipleriDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->BirimTipleriDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\BirimTipleriDVO|null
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
     * @return \StructType\BirimTipleriDVO|null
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
     * @return \StructType\BirimTipleriDVO|null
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
     * @return \StructType\BirimTipleriDVO|null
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
     * @return \StructType\BirimTipleriDVO|null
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
     * @return string BirimTipleriDVO
     */
    public function getAttributeName()
    {
        return 'BirimTipleriDVO';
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
     * @return \ArrayType\ArrayOfBirimTipleriDVO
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
