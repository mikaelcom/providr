<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfKurulKomisyonTipleriDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfKurulKomisyonTipleriDVO.
 */
class ArrayOfKurulKomisyonTipleriDVO extends AbstractStructArrayBase
{
    /**
     * The KurulKomisyonTipleriDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KurulKomisyonTipleriDVO[]
     */
    public $KurulKomisyonTipleriDVO;

    /**
     * Constructor method for ArrayOfKurulKomisyonTipleriDVO.
     *
     * @uses ArrayOfKurulKomisyonTipleriDVO::setKurulKomisyonTipleriDVO()
     *
     * @param \StructType\KurulKomisyonTipleriDVO[] $kurulKomisyonTipleriDVO
     */
    public function __construct(array $kurulKomisyonTipleriDVO = [])
    {
        $this
            ->setKurulKomisyonTipleriDVO($kurulKomisyonTipleriDVO);
    }

    /**
     * Get KurulKomisyonTipleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KurulKomisyonTipleriDVO[]|null
     */
    public function getKurulKomisyonTipleriDVO()
    {
        return isset($this->KurulKomisyonTipleriDVO) ? $this->KurulKomisyonTipleriDVO : null;
    }

    /**
     * Set KurulKomisyonTipleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KurulKomisyonTipleriDVO[] $kurulKomisyonTipleriDVO
     *
     * @return \ArrayType\ArrayOfKurulKomisyonTipleriDVO
     */
    public function setKurulKomisyonTipleriDVO(array $kurulKomisyonTipleriDVO = [])
    {
        foreach ($kurulKomisyonTipleriDVO as $arrayOfKurulKomisyonTipleriDVOKurulKomisyonTipleriDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfKurulKomisyonTipleriDVOKurulKomisyonTipleriDVOItem instanceof \StructType\KurulKomisyonTipleriDVO) {
                throw new \InvalidArgumentException(sprintf('The KurulKomisyonTipleriDVO property can only contain items of \StructType\KurulKomisyonTipleriDVO, "%s" given', is_object($arrayOfKurulKomisyonTipleriDVOKurulKomisyonTipleriDVOItem) ? get_class($arrayOfKurulKomisyonTipleriDVOKurulKomisyonTipleriDVOItem) : gettype($arrayOfKurulKomisyonTipleriDVOKurulKomisyonTipleriDVOItem)), __LINE__);
            }
        }
        if (is_null($kurulKomisyonTipleriDVO) || (is_array($kurulKomisyonTipleriDVO) && empty($kurulKomisyonTipleriDVO))) {
            unset($this->KurulKomisyonTipleriDVO);
        } else {
            $this->KurulKomisyonTipleriDVO = $kurulKomisyonTipleriDVO;
        }

        return $this;
    }

    /**
     * Add item to KurulKomisyonTipleriDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KurulKomisyonTipleriDVO $item
     *
     * @return \ArrayType\ArrayOfKurulKomisyonTipleriDVO
     */
    public function addToKurulKomisyonTipleriDVO(\StructType\KurulKomisyonTipleriDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\KurulKomisyonTipleriDVO) {
            throw new \InvalidArgumentException(sprintf('The KurulKomisyonTipleriDVO property can only contain items of \StructType\KurulKomisyonTipleriDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->KurulKomisyonTipleriDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\KurulKomisyonTipleriDVO|null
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
     * @return \StructType\KurulKomisyonTipleriDVO|null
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
     * @return \StructType\KurulKomisyonTipleriDVO|null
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
     * @return \StructType\KurulKomisyonTipleriDVO|null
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
     * @return \StructType\KurulKomisyonTipleriDVO|null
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
     * @return string KurulKomisyonTipleriDVO
     */
    public function getAttributeName()
    {
        return 'KurulKomisyonTipleriDVO';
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
     * @return \ArrayType\ArrayOfKurulKomisyonTipleriDVO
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
