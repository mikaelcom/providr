<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for OrgUnitsAddResponse StructType.
 */
class OrgUnitsAddResponse extends AbstractStructBase
{
    /**
     * The OrgUnitsAddResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\GoogleOrgUnitResponse
     */
    public $OrgUnitsAddResult;

    /**
     * Constructor method for OrgUnitsAddResponse.
     *
     * @uses OrgUnitsAddResponse::setOrgUnitsAddResult()
     *
     * @param \StructType\GoogleOrgUnitResponse $orgUnitsAddResult
     */
    public function __construct(\StructType\GoogleOrgUnitResponse $orgUnitsAddResult = null)
    {
        $this
            ->setOrgUnitsAddResult($orgUnitsAddResult);
    }

    /**
     * Get OrgUnitsAddResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\GoogleOrgUnitResponse|null
     */
    public function getOrgUnitsAddResult()
    {
        return isset($this->OrgUnitsAddResult) ? $this->OrgUnitsAddResult : null;
    }

    /**
     * Set OrgUnitsAddResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\GoogleOrgUnitResponse $orgUnitsAddResult
     *
     * @return \StructType\OrgUnitsAddResponse
     */
    public function setOrgUnitsAddResult(\StructType\GoogleOrgUnitResponse $orgUnitsAddResult = null)
    {
        if (is_null($orgUnitsAddResult) || (is_array($orgUnitsAddResult) && empty($orgUnitsAddResult))) {
            unset($this->OrgUnitsAddResult);
        } else {
            $this->OrgUnitsAddResult = $orgUnitsAddResult;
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
     * @return \StructType\OrgUnitsAddResponse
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
