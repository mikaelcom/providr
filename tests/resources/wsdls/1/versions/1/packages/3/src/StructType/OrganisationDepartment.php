<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for organisationDepartment StructType
 * Meta informations extracted from the WSDL
 * - documentation: To identify one or more production area / department / service where the resource was created/originated, in free text.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class OrganisationDepartment extends TextElementType
{
    /**
     * The _.
     *
     * @var \Capture\StructType\TextElementType
     */
    public $_;
    /**
     * The departmentId.
     *
     * @var string
     */
    public $departmentId;

    /**
     * Constructor method for organisationDepartment.
     *
     * @uses OrganisationDepartment::set_()
     * @uses OrganisationDepartment::setDepartmentId()
     *
     * @param \Capture\StructType\TextElementType $_
     * @param string                              $departmentId
     */
    public function __construct(\Capture\StructType\TextElementType $_ = null, $departmentId = null)
    {
        $this
            ->set_($_)
            ->setDepartmentId($departmentId);
    }

    /**
     * Get _ value.
     *
     * @return \Capture\StructType\TextElementType|null
     */
    public function get_()
    {
        return $this->_;
    }

    /**
     * Set _ value.
     *
     * @param \Capture\StructType\TextElementType $_
     *
     * @return \Capture\StructType\OrganisationDepartment
     */
    public function set_(\Capture\StructType\TextElementType $_ = null)
    {
        $this->_ = $_;

        return $this;
    }

    /**
     * Get departmentId value.
     *
     * @return string|null
     */
    public function getDepartmentId()
    {
        return $this->departmentId;
    }

    /**
     * Set departmentId value.
     *
     * @param string $departmentId
     *
     * @return \Capture\StructType\OrganisationDepartment
     */
    public function setDepartmentId($departmentId = null)
    {
        // validation for constraint: string
        if (!is_null($departmentId) && !is_string($departmentId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($departmentId)), __LINE__);
        }
        $this->departmentId = $departmentId;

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
     * @return \Capture\StructType\OrganisationDepartment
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
