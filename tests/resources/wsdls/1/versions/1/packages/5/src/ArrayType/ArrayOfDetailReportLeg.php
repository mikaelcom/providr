<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfDetailReportLeg ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfDetailReportLeg.
 */
class ArrayOfDetailReportLeg extends AbstractStructArrayBase
{
    /**
     * The DetailReportLeg
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\DetailReportLeg[]
     */
    public $DetailReportLeg;

    /**
     * Constructor method for ArrayOfDetailReportLeg.
     *
     * @uses ArrayOfDetailReportLeg::setDetailReportLeg()
     *
     * @param \StructType\DetailReportLeg[] $detailReportLeg
     */
    public function __construct(array $detailReportLeg = [])
    {
        $this
            ->setDetailReportLeg($detailReportLeg);
    }

    /**
     * Get DetailReportLeg value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\DetailReportLeg[]|null
     */
    public function getDetailReportLeg()
    {
        return isset($this->DetailReportLeg) ? $this->DetailReportLeg : null;
    }

    /**
     * Set DetailReportLeg value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\DetailReportLeg[] $detailReportLeg
     *
     * @return \ArrayType\ArrayOfDetailReportLeg
     */
    public function setDetailReportLeg(array $detailReportLeg = [])
    {
        foreach ($detailReportLeg as $arrayOfDetailReportLegDetailReportLegItem) {
            // validation for constraint: itemType
            if (!$arrayOfDetailReportLegDetailReportLegItem instanceof \StructType\DetailReportLeg) {
                throw new \InvalidArgumentException(sprintf('The DetailReportLeg property can only contain items of \StructType\DetailReportLeg, "%s" given', is_object($arrayOfDetailReportLegDetailReportLegItem) ? get_class($arrayOfDetailReportLegDetailReportLegItem) : gettype($arrayOfDetailReportLegDetailReportLegItem)), __LINE__);
            }
        }
        if (is_null($detailReportLeg) || (is_array($detailReportLeg) && empty($detailReportLeg))) {
            unset($this->DetailReportLeg);
        } else {
            $this->DetailReportLeg = $detailReportLeg;
        }

        return $this;
    }

    /**
     * Add item to DetailReportLeg value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\DetailReportLeg $item
     *
     * @return \ArrayType\ArrayOfDetailReportLeg
     */
    public function addToDetailReportLeg(\StructType\DetailReportLeg $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\DetailReportLeg) {
            throw new \InvalidArgumentException(sprintf('The DetailReportLeg property can only contain items of \StructType\DetailReportLeg, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->DetailReportLeg[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\DetailReportLeg|null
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
     * @return \StructType\DetailReportLeg|null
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
     * @return \StructType\DetailReportLeg|null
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
     * @return \StructType\DetailReportLeg|null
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
     * @return \StructType\DetailReportLeg|null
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
     * @return string DetailReportLeg
     */
    public function getAttributeName()
    {
        return 'DetailReportLeg';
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
     * @return \ArrayType\ArrayOfDetailReportLeg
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
