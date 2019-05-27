<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfPersonelDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfPersonelDVO.
 */
class ArrayOfPersonelDVO extends AbstractStructArrayBase
{
    /**
     * The PersonelDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\PersonelDVO[]
     */
    public $PersonelDVO;

    /**
     * Constructor method for ArrayOfPersonelDVO.
     *
     * @uses ArrayOfPersonelDVO::setPersonelDVO()
     *
     * @param \StructType\PersonelDVO[] $personelDVO
     */
    public function __construct(array $personelDVO = [])
    {
        $this
            ->setPersonelDVO($personelDVO);
    }

    /**
     * Get PersonelDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\PersonelDVO[]|null
     */
    public function getPersonelDVO()
    {
        return isset($this->PersonelDVO) ? $this->PersonelDVO : null;
    }

    /**
     * Set PersonelDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\PersonelDVO[] $personelDVO
     *
     * @return \ArrayType\ArrayOfPersonelDVO
     */
    public function setPersonelDVO(array $personelDVO = [])
    {
        foreach ($personelDVO as $arrayOfPersonelDVOPersonelDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfPersonelDVOPersonelDVOItem instanceof \StructType\PersonelDVO) {
                throw new \InvalidArgumentException(sprintf('The PersonelDVO property can only contain items of \StructType\PersonelDVO, "%s" given', is_object($arrayOfPersonelDVOPersonelDVOItem) ? get_class($arrayOfPersonelDVOPersonelDVOItem) : gettype($arrayOfPersonelDVOPersonelDVOItem)), __LINE__);
            }
        }
        if (is_null($personelDVO) || (is_array($personelDVO) && empty($personelDVO))) {
            unset($this->PersonelDVO);
        } else {
            $this->PersonelDVO = $personelDVO;
        }

        return $this;
    }

    /**
     * Add item to PersonelDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\PersonelDVO $item
     *
     * @return \ArrayType\ArrayOfPersonelDVO
     */
    public function addToPersonelDVO(\StructType\PersonelDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\PersonelDVO) {
            throw new \InvalidArgumentException(sprintf('The PersonelDVO property can only contain items of \StructType\PersonelDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->PersonelDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\PersonelDVO|null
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
     * @return \StructType\PersonelDVO|null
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
     * @return \StructType\PersonelDVO|null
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
     * @return \StructType\PersonelDVO|null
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
     * @return \StructType\PersonelDVO|null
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
     * @return string PersonelDVO
     */
    public function getAttributeName()
    {
        return 'PersonelDVO';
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
     * @return \ArrayType\ArrayOfPersonelDVO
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
