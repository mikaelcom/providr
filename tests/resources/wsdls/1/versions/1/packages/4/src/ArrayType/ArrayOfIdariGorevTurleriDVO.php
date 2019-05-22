<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfIdariGorevTurleriDVO ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfIdariGorevTurleriDVO.
 */
class ArrayOfIdariGorevTurleriDVO extends AbstractStructArrayBase
{
    /**
     * The IdariGorevTurleriDVO
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\IdariGorevTurleriDVO[]
     */
    public $IdariGorevTurleriDVO;

    /**
     * Constructor method for ArrayOfIdariGorevTurleriDVO.
     *
     * @uses ArrayOfIdariGorevTurleriDVO::setIdariGorevTurleriDVO()
     *
     * @param \StructType\IdariGorevTurleriDVO[] $idariGorevTurleriDVO
     */
    public function __construct(array $idariGorevTurleriDVO = [])
    {
        $this
            ->setIdariGorevTurleriDVO($idariGorevTurleriDVO);
    }

    /**
     * Get IdariGorevTurleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\IdariGorevTurleriDVO[]|null
     */
    public function getIdariGorevTurleriDVO()
    {
        return isset($this->IdariGorevTurleriDVO) ? $this->IdariGorevTurleriDVO : null;
    }

    /**
     * Set IdariGorevTurleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\IdariGorevTurleriDVO[] $idariGorevTurleriDVO
     *
     * @return \ArrayType\ArrayOfIdariGorevTurleriDVO
     */
    public function setIdariGorevTurleriDVO(array $idariGorevTurleriDVO = [])
    {
        foreach ($idariGorevTurleriDVO as $arrayOfIdariGorevTurleriDVOIdariGorevTurleriDVOItem) {
            // validation for constraint: itemType
            if (!$arrayOfIdariGorevTurleriDVOIdariGorevTurleriDVOItem instanceof \StructType\IdariGorevTurleriDVO) {
                throw new \InvalidArgumentException(sprintf('The IdariGorevTurleriDVO property can only contain items of \StructType\IdariGorevTurleriDVO, "%s" given', is_object($arrayOfIdariGorevTurleriDVOIdariGorevTurleriDVOItem) ? get_class($arrayOfIdariGorevTurleriDVOIdariGorevTurleriDVOItem) : gettype($arrayOfIdariGorevTurleriDVOIdariGorevTurleriDVOItem)), __LINE__);
            }
        }
        if (is_null($idariGorevTurleriDVO) || (is_array($idariGorevTurleriDVO) && empty($idariGorevTurleriDVO))) {
            unset($this->IdariGorevTurleriDVO);
        } else {
            $this->IdariGorevTurleriDVO = $idariGorevTurleriDVO;
        }

        return $this;
    }

    /**
     * Add item to IdariGorevTurleriDVO value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\IdariGorevTurleriDVO $item
     *
     * @return \ArrayType\ArrayOfIdariGorevTurleriDVO
     */
    public function addToIdariGorevTurleriDVO(\StructType\IdariGorevTurleriDVO $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\IdariGorevTurleriDVO) {
            throw new \InvalidArgumentException(sprintf('The IdariGorevTurleriDVO property can only contain items of \StructType\IdariGorevTurleriDVO, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->IdariGorevTurleriDVO[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\IdariGorevTurleriDVO|null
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
     * @return \StructType\IdariGorevTurleriDVO|null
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
     * @return \StructType\IdariGorevTurleriDVO|null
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
     * @return \StructType\IdariGorevTurleriDVO|null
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
     * @return \StructType\IdariGorevTurleriDVO|null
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
     * @return string IdariGorevTurleriDVO
     */
    public function getAttributeName()
    {
        return 'IdariGorevTurleriDVO';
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
     * @return \ArrayType\ArrayOfIdariGorevTurleriDVO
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
