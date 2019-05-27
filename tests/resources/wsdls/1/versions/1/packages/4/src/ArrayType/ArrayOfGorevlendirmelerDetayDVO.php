<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfGorevlendirmelerDetayDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfGorevlendirmelerDetayDVO.
 */
class ArrayOfGorevlendirmelerDetayDVO extends AbstractStructArrayBase
{
    /**
     * The GorevlendirmelerDetayDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GorevlendirmelerDetayDVO[]
     */
    public $GorevlendirmelerDetayDVO;

    /**
     * Constructor method for ArrayOfGorevlendirmelerDetayDVO.
     *
     * @uses ArrayOfGorevlendirmelerDetayDVO::setGorevlendirmelerDetayDVO()
     *
     * @param \StructType\GorevlendirmelerDetayDVO[] $gorevlendirmelerDetayDVO
     */
    public function __construct(array $gorevlendirmelerDetayDVO = [])
    {
        $this
            ->setGorevlendirmelerDetayDVO($gorevlendirmelerDetayDVO);
    }

    /**
     * Get GorevlendirmelerDetayDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GorevlendirmelerDetayDVO[]|null
     */
    public function getGorevlendirmelerDetayDVO()
    {
        return isset($this->GorevlendirmelerDetayDVO) ? $this->GorevlendirmelerDetayDVO : null;
    }

    /**
     * Set GorevlendirmelerDetayDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GorevlendirmelerDetayDVO[] $gorevlendirmelerDetayDVO
     *
     * @return \ArrayType\ArrayOfGorevlendirmelerDetayDVO
     */
    public function setGorevlendirmelerDetayDVO(array $gorevlendirmelerDetayDVO = [])
    {
        foreach ($gorevlendirmelerDetayDVO as $arrayOfGorevlendirmelerDetayDVOGorevlendirmelerDetayDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfGorevlendirmelerDetayDVOGorevlendirmelerDetayDVOItem instanceof \StructType\GorevlendirmelerDetayDVO) {
                throw new \InvalidArgumentException(sprintf('The GorevlendirmelerDetayDVO property can only contain items of \StructType\GorevlendirmelerDetayDVO, "%s" given', is_object($arrayOfGorevlendirmelerDetayDVOGorevlendirmelerDetayDVOItem) ? get_class($arrayOfGorevlendirmelerDetayDVOGorevlendirmelerDetayDVOItem) : gettype($arrayOfGorevlendirmelerDetayDVOGorevlendirmelerDetayDVOItem)), __LINE__);
            }
        }
        if (is_null($gorevlendirmelerDetayDVO) || (is_array($gorevlendirmelerDetayDVO) && empty($gorevlendirmelerDetayDVO))) {
            unset($this->GorevlendirmelerDetayDVO);
        } else {
            $this->GorevlendirmelerDetayDVO = $gorevlendirmelerDetayDVO;
        }

        return $this;
    }

    /**
     * Add item to GorevlendirmelerDetayDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\GorevlendirmelerDetayDVO $item
     *
     * @return \ArrayType\ArrayOfGorevlendirmelerDetayDVO
     */
    public function addToGorevlendirmelerDetayDVO(\StructType\GorevlendirmelerDetayDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\GorevlendirmelerDetayDVO) {
            throw new \InvalidArgumentException(sprintf('The GorevlendirmelerDetayDVO property can only contain items of \StructType\GorevlendirmelerDetayDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->GorevlendirmelerDetayDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\GorevlendirmelerDetayDVO|null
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
     * @return \StructType\GorevlendirmelerDetayDVO|null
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
     * @return \StructType\GorevlendirmelerDetayDVO|null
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
     * @return \StructType\GorevlendirmelerDetayDVO|null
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
     * @return \StructType\GorevlendirmelerDetayDVO|null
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
     * @return string GorevlendirmelerDetayDVO
     */
    public function getAttributeName()
    {
        return 'GorevlendirmelerDetayDVO';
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
     * @return \ArrayType\ArrayOfGorevlendirmelerDetayDVO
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
