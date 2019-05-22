<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfIAS_PersonelGorevlerDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfIAS_PersonelGorevlerDVO.
 */
class ArrayOfIAS_PersonelGorevlerDVO extends AbstractStructArrayBase
{
    /**
     * The IAS_PersonelGorevlerDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\IAS_PersonelGorevlerDVO[]
     */
    public $IAS_PersonelGorevlerDVO;

    /**
     * Constructor method for ArrayOfIAS_PersonelGorevlerDVO.
     *
     * @uses ArrayOfIAS_PersonelGorevlerDVO::setIAS_PersonelGorevlerDVO()
     *
     * @param \StructType\IAS_PersonelGorevlerDVO[] $iAS_PersonelGorevlerDVO
     */
    public function __construct(array $iAS_PersonelGorevlerDVO = [])
    {
        $this
            ->setIAS_PersonelGorevlerDVO($iAS_PersonelGorevlerDVO);
    }

    /**
     * Get IAS_PersonelGorevlerDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\IAS_PersonelGorevlerDVO[]|null
     */
    public function getIAS_PersonelGorevlerDVO()
    {
        return isset($this->IAS_PersonelGorevlerDVO) ? $this->IAS_PersonelGorevlerDVO : null;
    }

    /**
     * Set IAS_PersonelGorevlerDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\IAS_PersonelGorevlerDVO[] $iAS_PersonelGorevlerDVO
     *
     * @return \ArrayType\ArrayOfIAS_PersonelGorevlerDVO
     */
    public function setIAS_PersonelGorevlerDVO(array $iAS_PersonelGorevlerDVO = [])
    {
        foreach ($iAS_PersonelGorevlerDVO as $arrayOfIAS_PersonelGorevlerDVOIAS_PersonelGorevlerDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfIAS_PersonelGorevlerDVOIAS_PersonelGorevlerDVOItem instanceof \StructType\IAS_PersonelGorevlerDVO) {
                throw new \InvalidArgumentException(sprintf('The IAS_PersonelGorevlerDVO property can only contain items of \StructType\IAS_PersonelGorevlerDVO, "%s" given', is_object($arrayOfIAS_PersonelGorevlerDVOIAS_PersonelGorevlerDVOItem) ? get_class($arrayOfIAS_PersonelGorevlerDVOIAS_PersonelGorevlerDVOItem) : gettype($arrayOfIAS_PersonelGorevlerDVOIAS_PersonelGorevlerDVOItem)), __LINE__);
            }
        }
        if (is_null($iAS_PersonelGorevlerDVO) || (is_array($iAS_PersonelGorevlerDVO) && empty($iAS_PersonelGorevlerDVO))) {
            unset($this->IAS_PersonelGorevlerDVO);
        } else {
            $this->IAS_PersonelGorevlerDVO = $iAS_PersonelGorevlerDVO;
        }

        return $this;
    }

    /**
     * Add item to IAS_PersonelGorevlerDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\IAS_PersonelGorevlerDVO $item
     *
     * @return \ArrayType\ArrayOfIAS_PersonelGorevlerDVO
     */
    public function addToIAS_PersonelGorevlerDVO(\StructType\IAS_PersonelGorevlerDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\IAS_PersonelGorevlerDVO) {
            throw new \InvalidArgumentException(sprintf('The IAS_PersonelGorevlerDVO property can only contain items of \StructType\IAS_PersonelGorevlerDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->IAS_PersonelGorevlerDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\IAS_PersonelGorevlerDVO|null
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
     * @return \StructType\IAS_PersonelGorevlerDVO|null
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
     * @return \StructType\IAS_PersonelGorevlerDVO|null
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
     * @return \StructType\IAS_PersonelGorevlerDVO|null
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
     * @return \StructType\IAS_PersonelGorevlerDVO|null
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
     * @return string IAS_PersonelGorevlerDVO
     */
    public function getAttributeName()
    {
        return 'IAS_PersonelGorevlerDVO';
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
     * @return \ArrayType\ArrayOfIAS_PersonelGorevlerDVO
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
