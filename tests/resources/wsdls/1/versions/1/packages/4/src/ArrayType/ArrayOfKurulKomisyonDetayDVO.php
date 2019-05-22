<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfKurulKomisyonDetayDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfKurulKomisyonDetayDVO.
 */
class ArrayOfKurulKomisyonDetayDVO extends AbstractStructArrayBase
{
    /**
     * The KurulKomisyonDetayDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KurulKomisyonDetayDVO[]
     */
    public $KurulKomisyonDetayDVO;

    /**
     * Constructor method for ArrayOfKurulKomisyonDetayDVO.
     *
     * @uses ArrayOfKurulKomisyonDetayDVO::setKurulKomisyonDetayDVO()
     *
     * @param \StructType\KurulKomisyonDetayDVO[] $kurulKomisyonDetayDVO
     */
    public function __construct(array $kurulKomisyonDetayDVO = [])
    {
        $this
            ->setKurulKomisyonDetayDVO($kurulKomisyonDetayDVO);
    }

    /**
     * Get KurulKomisyonDetayDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KurulKomisyonDetayDVO[]|null
     */
    public function getKurulKomisyonDetayDVO()
    {
        return isset($this->KurulKomisyonDetayDVO) ? $this->KurulKomisyonDetayDVO : null;
    }

    /**
     * Set KurulKomisyonDetayDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KurulKomisyonDetayDVO[] $kurulKomisyonDetayDVO
     *
     * @return \ArrayType\ArrayOfKurulKomisyonDetayDVO
     */
    public function setKurulKomisyonDetayDVO(array $kurulKomisyonDetayDVO = [])
    {
        foreach ($kurulKomisyonDetayDVO as $arrayOfKurulKomisyonDetayDVOKurulKomisyonDetayDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfKurulKomisyonDetayDVOKurulKomisyonDetayDVOItem instanceof \StructType\KurulKomisyonDetayDVO) {
                throw new \InvalidArgumentException(sprintf('The KurulKomisyonDetayDVO property can only contain items of \StructType\KurulKomisyonDetayDVO, "%s" given', is_object($arrayOfKurulKomisyonDetayDVOKurulKomisyonDetayDVOItem) ? get_class($arrayOfKurulKomisyonDetayDVOKurulKomisyonDetayDVOItem) : gettype($arrayOfKurulKomisyonDetayDVOKurulKomisyonDetayDVOItem)), __LINE__);
            }
        }
        if (is_null($kurulKomisyonDetayDVO) || (is_array($kurulKomisyonDetayDVO) && empty($kurulKomisyonDetayDVO))) {
            unset($this->KurulKomisyonDetayDVO);
        } else {
            $this->KurulKomisyonDetayDVO = $kurulKomisyonDetayDVO;
        }

        return $this;
    }

    /**
     * Add item to KurulKomisyonDetayDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KurulKomisyonDetayDVO $item
     *
     * @return \ArrayType\ArrayOfKurulKomisyonDetayDVO
     */
    public function addToKurulKomisyonDetayDVO(\StructType\KurulKomisyonDetayDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\KurulKomisyonDetayDVO) {
            throw new \InvalidArgumentException(sprintf('The KurulKomisyonDetayDVO property can only contain items of \StructType\KurulKomisyonDetayDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->KurulKomisyonDetayDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\KurulKomisyonDetayDVO|null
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
     * @return \StructType\KurulKomisyonDetayDVO|null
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
     * @return \StructType\KurulKomisyonDetayDVO|null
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
     * @return \StructType\KurulKomisyonDetayDVO|null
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
     * @return \StructType\KurulKomisyonDetayDVO|null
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
     * @return string KurulKomisyonDetayDVO
     */
    public function getAttributeName()
    {
        return 'KurulKomisyonDetayDVO';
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
     * @return \ArrayType\ArrayOfKurulKomisyonDetayDVO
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
