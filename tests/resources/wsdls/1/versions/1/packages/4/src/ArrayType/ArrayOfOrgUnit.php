<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfOrgUnit ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfOrgUnit.
 */
class ArrayOfOrgUnit extends AbstractStructArrayBase
{
    /**
     * The OrgUnit
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\OrgUnit[]
     */
    public $OrgUnit;

    /**
     * Constructor method for ArrayOfOrgUnit.
     *
     * @uses ArrayOfOrgUnit::setOrgUnit()
     *
     * @param \StructType\OrgUnit[] $orgUnit
     */
    public function __construct(array $orgUnit = [])
    {
        $this
            ->setOrgUnit($orgUnit);
    }

    /**
     * Get OrgUnit value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\OrgUnit[]|null
     */
    public function getOrgUnit()
    {
        return isset($this->OrgUnit) ? $this->OrgUnit : null;
    }

    /**
     * Set OrgUnit value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\OrgUnit[] $orgUnit
     *
     * @return \ArrayType\ArrayOfOrgUnit
     */
    public function setOrgUnit(array $orgUnit = [])
    {
        foreach ($orgUnit as $arrayOfOrgUnitOrgUnitItem) {
            // validation for constraint: itemType
            if (!$arrayOfOrgUnitOrgUnitItem instanceof \StructType\OrgUnit) {
                throw new \InvalidArgumentException(sprintf('The OrgUnit property can only contain items of \StructType\OrgUnit, "%s" given', is_object($arrayOfOrgUnitOrgUnitItem) ? get_class($arrayOfOrgUnitOrgUnitItem) : gettype($arrayOfOrgUnitOrgUnitItem)), __LINE__);
            }
        }
        if (is_null($orgUnit) || (is_array($orgUnit) && empty($orgUnit))) {
            unset($this->OrgUnit);
        } else {
            $this->OrgUnit = $orgUnit;
        }

        return $this;
    }

    /**
     * Add item to OrgUnit value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\OrgUnit $item
     *
     * @return \ArrayType\ArrayOfOrgUnit
     */
    public function addToOrgUnit(\StructType\OrgUnit $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\OrgUnit) {
            throw new \InvalidArgumentException(sprintf('The OrgUnit property can only contain items of \StructType\OrgUnit, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->OrgUnit[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\OrgUnit|null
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
     * @return \StructType\OrgUnit|null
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
     * @return \StructType\OrgUnit|null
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
     * @return \StructType\OrgUnit|null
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
     * @return \StructType\OrgUnit|null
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
     * @return string OrgUnit
     */
    public function getAttributeName()
    {
        return 'OrgUnit';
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
     * @return \ArrayType\ArrayOfOrgUnit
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
