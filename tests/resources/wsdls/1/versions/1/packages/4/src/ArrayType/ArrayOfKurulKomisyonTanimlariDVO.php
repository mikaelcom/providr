<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfKurulKomisyonTanimlariDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfKurulKomisyonTanimlariDVO.
 */
class ArrayOfKurulKomisyonTanimlariDVO extends AbstractStructArrayBase
{
    /**
     * The KurulKomisyonTanimlariDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KurulKomisyonTanimlariDVO[]
     */
    public $KurulKomisyonTanimlariDVO;

    /**
     * Constructor method for ArrayOfKurulKomisyonTanimlariDVO.
     *
     * @uses ArrayOfKurulKomisyonTanimlariDVO::setKurulKomisyonTanimlariDVO()
     *
     * @param \StructType\KurulKomisyonTanimlariDVO[] $kurulKomisyonTanimlariDVO
     */
    public function __construct(array $kurulKomisyonTanimlariDVO = [])
    {
        $this
            ->setKurulKomisyonTanimlariDVO($kurulKomisyonTanimlariDVO);
    }

    /**
     * Get KurulKomisyonTanimlariDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KurulKomisyonTanimlariDVO[]|null
     */
    public function getKurulKomisyonTanimlariDVO()
    {
        return isset($this->KurulKomisyonTanimlariDVO) ? $this->KurulKomisyonTanimlariDVO : null;
    }

    /**
     * Set KurulKomisyonTanimlariDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KurulKomisyonTanimlariDVO[] $kurulKomisyonTanimlariDVO
     *
     * @return \ArrayType\ArrayOfKurulKomisyonTanimlariDVO
     */
    public function setKurulKomisyonTanimlariDVO(array $kurulKomisyonTanimlariDVO = [])
    {
        foreach ($kurulKomisyonTanimlariDVO as $arrayOfKurulKomisyonTanimlariDVOKurulKomisyonTanimlariDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfKurulKomisyonTanimlariDVOKurulKomisyonTanimlariDVOItem instanceof \StructType\KurulKomisyonTanimlariDVO) {
                throw new \InvalidArgumentException(sprintf('The KurulKomisyonTanimlariDVO property can only contain items of \StructType\KurulKomisyonTanimlariDVO, "%s" given', is_object($arrayOfKurulKomisyonTanimlariDVOKurulKomisyonTanimlariDVOItem) ? get_class($arrayOfKurulKomisyonTanimlariDVOKurulKomisyonTanimlariDVOItem) : gettype($arrayOfKurulKomisyonTanimlariDVOKurulKomisyonTanimlariDVOItem)), __LINE__);
            }
        }
        if (is_null($kurulKomisyonTanimlariDVO) || (is_array($kurulKomisyonTanimlariDVO) && empty($kurulKomisyonTanimlariDVO))) {
            unset($this->KurulKomisyonTanimlariDVO);
        } else {
            $this->KurulKomisyonTanimlariDVO = $kurulKomisyonTanimlariDVO;
        }

        return $this;
    }

    /**
     * Add item to KurulKomisyonTanimlariDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KurulKomisyonTanimlariDVO $item
     *
     * @return \ArrayType\ArrayOfKurulKomisyonTanimlariDVO
     */
    public function addToKurulKomisyonTanimlariDVO(\StructType\KurulKomisyonTanimlariDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\KurulKomisyonTanimlariDVO) {
            throw new \InvalidArgumentException(sprintf('The KurulKomisyonTanimlariDVO property can only contain items of \StructType\KurulKomisyonTanimlariDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->KurulKomisyonTanimlariDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\KurulKomisyonTanimlariDVO|null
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
     * @return \StructType\KurulKomisyonTanimlariDVO|null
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
     * @return \StructType\KurulKomisyonTanimlariDVO|null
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
     * @return \StructType\KurulKomisyonTanimlariDVO|null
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
     * @return \StructType\KurulKomisyonTanimlariDVO|null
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
     * @return string KurulKomisyonTanimlariDVO
     */
    public function getAttributeName()
    {
        return 'KurulKomisyonTanimlariDVO';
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
     * @return \ArrayType\ArrayOfKurulKomisyonTanimlariDVO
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
