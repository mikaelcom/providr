<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfCalculateMilesReport ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfCalculateMilesReport.
 */
class ArrayOfCalculateMilesReport extends AbstractStructArrayBase
{
    /**
     * The CalculateMilesReport
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CalculateMilesReport[]
     */
    public $CalculateMilesReport;

    /**
     * Constructor method for ArrayOfCalculateMilesReport.
     *
     * @uses ArrayOfCalculateMilesReport::setCalculateMilesReport()
     *
     * @param \StructType\CalculateMilesReport[] $calculateMilesReport
     */
    public function __construct(array $calculateMilesReport = [])
    {
        $this
            ->setCalculateMilesReport($calculateMilesReport);
    }

    /**
     * Get CalculateMilesReport value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CalculateMilesReport[]|null
     */
    public function getCalculateMilesReport()
    {
        return isset($this->CalculateMilesReport) ? $this->CalculateMilesReport : null;
    }

    /**
     * Set CalculateMilesReport value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\CalculateMilesReport[] $calculateMilesReport
     *
     * @return \ArrayType\ArrayOfCalculateMilesReport
     */
    public function setCalculateMilesReport(array $calculateMilesReport = [])
    {
        foreach ($calculateMilesReport as $arrayOfCalculateMilesReportCalculateMilesReportItem) {
            // validation for constraint: itemType
            if (!$arrayOfCalculateMilesReportCalculateMilesReportItem instanceof \StructType\CalculateMilesReport) {
                throw new \InvalidArgumentException(sprintf('The CalculateMilesReport property can only contain items of \StructType\CalculateMilesReport, "%s" given', is_object($arrayOfCalculateMilesReportCalculateMilesReportItem) ? get_class($arrayOfCalculateMilesReportCalculateMilesReportItem) : gettype($arrayOfCalculateMilesReportCalculateMilesReportItem)), __LINE__);
            }
        }
        if (is_null($calculateMilesReport) || (is_array($calculateMilesReport) && empty($calculateMilesReport))) {
            unset($this->CalculateMilesReport);
        } else {
            $this->CalculateMilesReport = $calculateMilesReport;
        }

        return $this;
    }

    /**
     * Add item to CalculateMilesReport value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\CalculateMilesReport $item
     *
     * @return \ArrayType\ArrayOfCalculateMilesReport
     */
    public function addToCalculateMilesReport(\StructType\CalculateMilesReport $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\CalculateMilesReport) {
            throw new \InvalidArgumentException(sprintf('The CalculateMilesReport property can only contain items of \StructType\CalculateMilesReport, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->CalculateMilesReport[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\CalculateMilesReport|null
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
     * @return \StructType\CalculateMilesReport|null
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
     * @return \StructType\CalculateMilesReport|null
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
     * @return \StructType\CalculateMilesReport|null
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
     * @return \StructType\CalculateMilesReport|null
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
     * @return string CalculateMilesReport
     */
    public function getAttributeName()
    {
        return 'CalculateMilesReport';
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
     * @return \ArrayType\ArrayOfCalculateMilesReport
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
