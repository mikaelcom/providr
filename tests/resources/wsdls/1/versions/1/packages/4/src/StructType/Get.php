<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Get StructType.
 */
class Get extends AbstractStructBase
{
    /**
     * The orgUnit
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GoogleOrgUnitRequest
     */
    public $orgUnit;

    /**
     * Constructor method for Get.
     *
     * @uses Get::setOrgUnit()
     *
     * @param \StructType\GoogleOrgUnitRequest $orgUnit
     */
    public function __construct(\StructType\GoogleOrgUnitRequest $orgUnit = null)
    {
        $this
            ->setOrgUnit($orgUnit);
    }

    /**
     * Get orgUnit value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GoogleOrgUnitRequest|null
     */
    public function getOrgUnit()
    {
        return isset($this->orgUnit) ? $this->orgUnit : null;
    }

    /**
     * Set orgUnit value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GoogleOrgUnitRequest $orgUnit
     *
     * @return \StructType\Get
     */
    public function setOrgUnit(\StructType\GoogleOrgUnitRequest $orgUnit = null)
    {
        if (is_null($orgUnit) || (is_array($orgUnit) && empty($orgUnit))) {
            unset($this->orgUnit);
        } else {
            $this->orgUnit = $orgUnit;
        }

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
     * @return \StructType\Get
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
