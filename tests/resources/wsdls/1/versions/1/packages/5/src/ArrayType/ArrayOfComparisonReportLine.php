<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfComparisonReportLine ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfComparisonReportLine.
 */
class ArrayOfComparisonReportLine extends AbstractStructArrayBase
{
    /**
     * The ComparisonReportLine
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\ComparisonReportLine[]
     */
    public $ComparisonReportLine;

    /**
     * Constructor method for ArrayOfComparisonReportLine.
     *
     * @uses ArrayOfComparisonReportLine::setComparisonReportLine()
     *
     * @param \StructType\ComparisonReportLine[] $comparisonReportLine
     */
    public function __construct(array $comparisonReportLine = [])
    {
        $this
            ->setComparisonReportLine($comparisonReportLine);
    }

    /**
     * Get ComparisonReportLine value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\ComparisonReportLine[]|null
     */
    public function getComparisonReportLine()
    {
        return isset($this->ComparisonReportLine) ? $this->ComparisonReportLine : null;
    }

    /**
     * Set ComparisonReportLine value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\ComparisonReportLine[] $comparisonReportLine
     *
     * @return \ArrayType\ArrayOfComparisonReportLine
     */
    public function setComparisonReportLine(array $comparisonReportLine = [])
    {
        foreach ($comparisonReportLine as $arrayOfComparisonReportLineComparisonReportLineItem) {
            // validation for constraint: itemType
            if (!$arrayOfComparisonReportLineComparisonReportLineItem instanceof \StructType\ComparisonReportLine) {
                throw new \InvalidArgumentException(sprintf('The ComparisonReportLine property can only contain items of \StructType\ComparisonReportLine, "%s" given', is_object($arrayOfComparisonReportLineComparisonReportLineItem) ? get_class($arrayOfComparisonReportLineComparisonReportLineItem) : gettype($arrayOfComparisonReportLineComparisonReportLineItem)), __LINE__);
            }
        }
        if (is_null($comparisonReportLine) || (is_array($comparisonReportLine) && empty($comparisonReportLine))) {
            unset($this->ComparisonReportLine);
        } else {
            $this->ComparisonReportLine = $comparisonReportLine;
        }

        return $this;
    }

    /**
     * Add item to ComparisonReportLine value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\ComparisonReportLine $item
     *
     * @return \ArrayType\ArrayOfComparisonReportLine
     */
    public function addToComparisonReportLine(\StructType\ComparisonReportLine $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\ComparisonReportLine) {
            throw new \InvalidArgumentException(sprintf('The ComparisonReportLine property can only contain items of \StructType\ComparisonReportLine, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->ComparisonReportLine[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\ComparisonReportLine|null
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
     * @return \StructType\ComparisonReportLine|null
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
     * @return \StructType\ComparisonReportLine|null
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
     * @return \StructType\ComparisonReportLine|null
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
     * @return \StructType\ComparisonReportLine|null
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
     * @return string ComparisonReportLine
     */
    public function getAttributeName()
    {
        return 'ComparisonReportLine';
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
     * @return \ArrayType\ArrayOfComparisonReportLine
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
