<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfGorevlendirmeMaddeleriDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfGorevlendirmeMaddeleriDVO.
 */
class ArrayOfGorevlendirmeMaddeleriDVO extends AbstractStructArrayBase
{
    /**
     * The GorevlendirmeMaddeleriDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GorevlendirmeMaddeleriDVO[]
     */
    public $GorevlendirmeMaddeleriDVO;

    /**
     * Constructor method for ArrayOfGorevlendirmeMaddeleriDVO.
     *
     * @uses ArrayOfGorevlendirmeMaddeleriDVO::setGorevlendirmeMaddeleriDVO()
     *
     * @param \StructType\GorevlendirmeMaddeleriDVO[] $gorevlendirmeMaddeleriDVO
     */
    public function __construct(array $gorevlendirmeMaddeleriDVO = [])
    {
        $this
            ->setGorevlendirmeMaddeleriDVO($gorevlendirmeMaddeleriDVO);
    }

    /**
     * Get GorevlendirmeMaddeleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GorevlendirmeMaddeleriDVO[]|null
     */
    public function getGorevlendirmeMaddeleriDVO()
    {
        return isset($this->GorevlendirmeMaddeleriDVO) ? $this->GorevlendirmeMaddeleriDVO : null;
    }

    /**
     * Set GorevlendirmeMaddeleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GorevlendirmeMaddeleriDVO[] $gorevlendirmeMaddeleriDVO
     *
     * @return \ArrayType\ArrayOfGorevlendirmeMaddeleriDVO
     */
    public function setGorevlendirmeMaddeleriDVO(array $gorevlendirmeMaddeleriDVO = [])
    {
        foreach ($gorevlendirmeMaddeleriDVO as $arrayOfGorevlendirmeMaddeleriDVOGorevlendirmeMaddeleriDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfGorevlendirmeMaddeleriDVOGorevlendirmeMaddeleriDVOItem instanceof \StructType\GorevlendirmeMaddeleriDVO) {
                throw new \InvalidArgumentException(sprintf('The GorevlendirmeMaddeleriDVO property can only contain items of \StructType\GorevlendirmeMaddeleriDVO, "%s" given', is_object($arrayOfGorevlendirmeMaddeleriDVOGorevlendirmeMaddeleriDVOItem) ? get_class($arrayOfGorevlendirmeMaddeleriDVOGorevlendirmeMaddeleriDVOItem) : gettype($arrayOfGorevlendirmeMaddeleriDVOGorevlendirmeMaddeleriDVOItem)), __LINE__);
            }
        }
        if (is_null($gorevlendirmeMaddeleriDVO) || (is_array($gorevlendirmeMaddeleriDVO) && empty($gorevlendirmeMaddeleriDVO))) {
            unset($this->GorevlendirmeMaddeleriDVO);
        } else {
            $this->GorevlendirmeMaddeleriDVO = $gorevlendirmeMaddeleriDVO;
        }

        return $this;
    }

    /**
     * Add item to GorevlendirmeMaddeleriDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GorevlendirmeMaddeleriDVO $item
     *
     * @return \ArrayType\ArrayOfGorevlendirmeMaddeleriDVO
     */
    public function addToGorevlendirmeMaddeleriDVO(\StructType\GorevlendirmeMaddeleriDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\GorevlendirmeMaddeleriDVO) {
            throw new \InvalidArgumentException(sprintf('The GorevlendirmeMaddeleriDVO property can only contain items of \StructType\GorevlendirmeMaddeleriDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->GorevlendirmeMaddeleriDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\GorevlendirmeMaddeleriDVO|null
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
     * @return \StructType\GorevlendirmeMaddeleriDVO|null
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
     * @return \StructType\GorevlendirmeMaddeleriDVO|null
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
     * @return \StructType\GorevlendirmeMaddeleriDVO|null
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
     * @return \StructType\GorevlendirmeMaddeleriDVO|null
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
     * @return string GorevlendirmeMaddeleriDVO
     */
    public function getAttributeName()
    {
        return 'GorevlendirmeMaddeleriDVO';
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
     * @return \ArrayType\ArrayOfGorevlendirmeMaddeleriDVO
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
