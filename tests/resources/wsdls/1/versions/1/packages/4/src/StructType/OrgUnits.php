<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for OrgUnits StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:OrgUnits.
 */
class OrgUnits extends AbstractStructBase
{
    /**
     * The ETag
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ETag;
    /**
     * The Kind
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Kind;
    /**
     * The OrganizationUnits
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfOrgUnit
     */
    public $OrganizationUnits;

    /**
     * Constructor method for OrgUnits.
     *
     * @uses OrgUnits::setETag()
     * @uses OrgUnits::setKind()
     * @uses OrgUnits::setOrganizationUnits()
     *
     * @param string                    $eTag
     * @param string                    $kind
     * @param \ArrayType\ArrayOfOrgUnit $organizationUnits
     */
    public function __construct($eTag = null, $kind = null, \ArrayType\ArrayOfOrgUnit $organizationUnits = null)
    {
        $this
            ->setETag($eTag)
            ->setKind($kind)
            ->setOrganizationUnits($organizationUnits);
    }

    /**
     * Get ETag value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getETag()
    {
        return isset($this->ETag) ? $this->ETag : null;
    }

    /**
     * Set ETag value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eTag
     *
     * @return \StructType\OrgUnits
     */
    public function setETag($eTag = null)
    {
        // validation for constraint: string
        if (!is_null($eTag) && !is_string($eTag)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eTag)), __LINE__);
        }
        if (is_null($eTag) || (is_array($eTag) && empty($eTag))) {
            unset($this->ETag);
        } else {
            $this->ETag = $eTag;
        }

        return $this;
    }

    /**
     * Get Kind value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKind()
    {
        return isset($this->Kind) ? $this->Kind : null;
    }

    /**
     * Set Kind value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kind
     *
     * @return \StructType\OrgUnits
     */
    public function setKind($kind = null)
    {
        // validation for constraint: string
        if (!is_null($kind) && !is_string($kind)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kind)), __LINE__);
        }
        if (is_null($kind) || (is_array($kind) && empty($kind))) {
            unset($this->Kind);
        } else {
            $this->Kind = $kind;
        }

        return $this;
    }

    /**
     * Get OrganizationUnits value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfOrgUnit|null
     */
    public function getOrganizationUnits()
    {
        return isset($this->OrganizationUnits) ? $this->OrganizationUnits : null;
    }

    /**
     * Set OrganizationUnits value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfOrgUnit $organizationUnits
     *
     * @return \StructType\OrgUnits
     */
    public function setOrganizationUnits(\ArrayType\ArrayOfOrgUnit $organizationUnits = null)
    {
        if (is_null($organizationUnits) || (is_array($organizationUnits) && empty($organizationUnits))) {
            unset($this->OrganizationUnits);
        } else {
            $this->OrganizationUnits = $organizationUnits;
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
     * @return \StructType\OrgUnits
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
