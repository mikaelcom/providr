<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for QueryJobRequestByFilterType StructType
 * Meta informations extracted from the WSDL
 * - documentation: This type is part of the FIMS service common status interface and provides a mechanism query jobs and retrieve information associated to them. A client can request the status of jobs that meet requirements specified by a filter
 * object.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class QueryJobRequestByFilterType extends QueryJobRequestType
{
    /**
     * The listFilter
     * Meta informations extracted from the WSDL
     * - documentation: This element defines the filtering parameters to list jobs for which status is to be retrieved. | Mandatory | Not appplicable
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var \Capture\StructType\ListFilterType
     */
    public $listFilter;

    /**
     * Constructor method for QueryJobRequestByFilterType.
     *
     * @uses QueryJobRequestByFilterType::setListFilter()
     *
     * @param \Capture\StructType\ListFilterType $listFilter
     */
    public function __construct(\Capture\StructType\ListFilterType $listFilter = null)
    {
        $this
            ->setListFilter($listFilter);
    }

    /**
     * Get listFilter value.
     *
     * @return \Capture\StructType\ListFilterType
     */
    public function getListFilter()
    {
        return $this->listFilter;
    }

    /**
     * Set listFilter value.
     *
     * @param \Capture\StructType\ListFilterType $listFilter
     *
     * @return \Capture\StructType\QueryJobRequestByFilterType
     */
    public function setListFilter(\Capture\StructType\ListFilterType $listFilter = null)
    {
        $this->listFilter = $listFilter;

        return $this;
    }

    /**
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \Capture\StructType\QueryJobRequestByFilterType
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
