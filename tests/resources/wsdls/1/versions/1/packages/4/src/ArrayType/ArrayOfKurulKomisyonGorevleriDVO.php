<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfKurulKomisyonGorevleriDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfKurulKomisyonGorevleriDVO.
 */
class ArrayOfKurulKomisyonGorevleriDVO extends AbstractStructArrayBase
{
    /**
     * The KurulKomisyonGorevleriDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\KurulKomisyonGorevleriDVO[]
     */
    public $KurulKomisyonGorevleriDVO;

    /**
     * Constructor method for ArrayOfKurulKomisyonGorevleriDVO.
     *
     * @uses ArrayOfKurulKomisyonGorevleriDVO::setKurulKomisyonGorevleriDVO()
     *
     * @param \StructType\KurulKomisyonGorevleriDVO[] $kurulKomisyonGorevleriDVO
     */
    public function __construct(array $kurulKomisyonGorevleriDVO = [])
    {
        $this
            ->setKurulKomisyonGorevleriDVO($kurulKomisyonGorevleriDVO);
    }

    /**
     * Get KurulKomisyonGorevleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\KurulKomisyonGorevleriDVO[]|null
     */
    public function getKurulKomisyonGorevleriDVO()
    {
        return isset($this->KurulKomisyonGorevleriDVO) ? $this->KurulKomisyonGorevleriDVO : null;
    }

    /**
     * Set KurulKomisyonGorevleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KurulKomisyonGorevleriDVO[] $kurulKomisyonGorevleriDVO
     *
     * @return \ArrayType\ArrayOfKurulKomisyonGorevleriDVO
     */
    public function setKurulKomisyonGorevleriDVO(array $kurulKomisyonGorevleriDVO = [])
    {
        foreach ($kurulKomisyonGorevleriDVO as $arrayOfKurulKomisyonGorevleriDVOKurulKomisyonGorevleriDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfKurulKomisyonGorevleriDVOKurulKomisyonGorevleriDVOItem instanceof \StructType\KurulKomisyonGorevleriDVO) {
                throw new \InvalidArgumentException(sprintf('The KurulKomisyonGorevleriDVO property can only contain items of \StructType\KurulKomisyonGorevleriDVO, "%s" given', is_object($arrayOfKurulKomisyonGorevleriDVOKurulKomisyonGorevleriDVOItem) ? get_class($arrayOfKurulKomisyonGorevleriDVOKurulKomisyonGorevleriDVOItem) : gettype($arrayOfKurulKomisyonGorevleriDVOKurulKomisyonGorevleriDVOItem)), __LINE__);
            }
        }
        if (is_null($kurulKomisyonGorevleriDVO) || (is_array($kurulKomisyonGorevleriDVO) && empty($kurulKomisyonGorevleriDVO))) {
            unset($this->KurulKomisyonGorevleriDVO);
        } else {
            $this->KurulKomisyonGorevleriDVO = $kurulKomisyonGorevleriDVO;
        }

        return $this;
    }

    /**
     * Add item to KurulKomisyonGorevleriDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KurulKomisyonGorevleriDVO $item
     *
     * @return \ArrayType\ArrayOfKurulKomisyonGorevleriDVO
     */
    public function addToKurulKomisyonGorevleriDVO(\StructType\KurulKomisyonGorevleriDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\KurulKomisyonGorevleriDVO) {
            throw new \InvalidArgumentException(sprintf('The KurulKomisyonGorevleriDVO property can only contain items of \StructType\KurulKomisyonGorevleriDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->KurulKomisyonGorevleriDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\KurulKomisyonGorevleriDVO|null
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
     * @return \StructType\KurulKomisyonGorevleriDVO|null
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
     * @return \StructType\KurulKomisyonGorevleriDVO|null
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
     * @return \StructType\KurulKomisyonGorevleriDVO|null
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
     * @return \StructType\KurulKomisyonGorevleriDVO|null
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
     * @return string KurulKomisyonGorevleriDVO
     */
    public function getAttributeName()
    {
        return 'KurulKomisyonGorevleriDVO';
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
     * @return \ArrayType\ArrayOfKurulKomisyonGorevleriDVO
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
