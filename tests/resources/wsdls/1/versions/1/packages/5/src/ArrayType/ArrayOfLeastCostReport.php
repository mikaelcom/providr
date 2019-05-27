<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfLeastCostReport ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfLeastCostReport.
 */
class ArrayOfLeastCostReport extends AbstractStructArrayBase
{
    /**
     * The LeastCostReport
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LeastCostReport[]
     */
    public $LeastCostReport;

    /**
     * Constructor method for ArrayOfLeastCostReport.
     *
     * @uses ArrayOfLeastCostReport::setLeastCostReport()
     *
     * @param \StructType\LeastCostReport[] $leastCostReport
     */
    public function __construct(array $leastCostReport = [])
    {
        $this
            ->setLeastCostReport($leastCostReport);
    }

    /**
     * Get LeastCostReport value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LeastCostReport[]|null
     */
    public function getLeastCostReport()
    {
        return isset($this->LeastCostReport) ? $this->LeastCostReport : null;
    }

    /**
     * Set LeastCostReport value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\LeastCostReport[] $leastCostReport
     *
     * @return \ArrayType\ArrayOfLeastCostReport
     */
    public function setLeastCostReport(array $leastCostReport = [])
    {
        foreach ($leastCostReport as $arrayOfLeastCostReportLeastCostReportItem) {
            // validation for constraint: itemType
            if (!$arrayOfLeastCostReportLeastCostReportItem instanceof \StructType\LeastCostReport) {
                throw new \InvalidArgumentException(sprintf('The LeastCostReport property can only contain items of \StructType\LeastCostReport, "%s" given', is_object($arrayOfLeastCostReportLeastCostReportItem) ? get_class($arrayOfLeastCostReportLeastCostReportItem) : gettype($arrayOfLeastCostReportLeastCostReportItem)), __LINE__);
            }
        }
        if (is_null($leastCostReport) || (is_array($leastCostReport) && empty($leastCostReport))) {
            unset($this->LeastCostReport);
        } else {
            $this->LeastCostReport = $leastCostReport;
        }

        return $this;
    }

    /**
     * Add item to LeastCostReport value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\LeastCostReport $item
     *
     * @return \ArrayType\ArrayOfLeastCostReport
     */
    public function addToLeastCostReport(\StructType\LeastCostReport $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\LeastCostReport) {
            throw new \InvalidArgumentException(sprintf('The LeastCostReport property can only contain items of \StructType\LeastCostReport, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->LeastCostReport[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\LeastCostReport|null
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
     * @return \StructType\LeastCostReport|null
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
     * @return \StructType\LeastCostReport|null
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
     * @return \StructType\LeastCostReport|null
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
     * @return \StructType\LeastCostReport|null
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
     * @return string LeastCostReport
     */
    public function getAttributeName()
    {
        return 'LeastCostReport';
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
     * @return \ArrayType\ArrayOfLeastCostReport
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
