<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for OrgUnit StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:OrgUnit.
 */
class OrgUnit extends AbstractStructBase
{
    /**
     * The BlockInheritance
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var bool
     */
    public $BlockInheritance;
    /**
     * The Description
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Description;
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
     * The Name
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Name;
    /**
     * The OrgUnitId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OrgUnitId;
    /**
     * The OrgUnitPath
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OrgUnitPath;
    /**
     * The ParentOrgUnitId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ParentOrgUnitId;
    /**
     * The ParentOrgUnitPath
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ParentOrgUnitPath;

    /**
     * Constructor method for OrgUnit.
     *
     * @uses OrgUnit::setBlockInheritance()
     * @uses OrgUnit::setDescription()
     * @uses OrgUnit::setETag()
     * @uses OrgUnit::setKind()
     * @uses OrgUnit::setName()
     * @uses OrgUnit::setOrgUnitId()
     * @uses OrgUnit::setOrgUnitPath()
     * @uses OrgUnit::setParentOrgUnitId()
     * @uses OrgUnit::setParentOrgUnitPath()
     *
     * @param bool   $blockInheritance
     * @param string $description
     * @param string $eTag
     * @param string $kind
     * @param string $name
     * @param string $orgUnitId
     * @param string $orgUnitPath
     * @param string $parentOrgUnitId
     * @param string $parentOrgUnitPath
     */
    public function __construct($blockInheritance = null, $description = null, $eTag = null, $kind = null, $name = null, $orgUnitId = null, $orgUnitPath = null, $parentOrgUnitId = null, $parentOrgUnitPath = null)
    {
        $this
            ->setBlockInheritance($blockInheritance)
            ->setDescription($description)
            ->setETag($eTag)
            ->setKind($kind)
            ->setName($name)
            ->setOrgUnitId($orgUnitId)
            ->setOrgUnitPath($orgUnitPath)
            ->setParentOrgUnitId($parentOrgUnitId)
            ->setParentOrgUnitPath($parentOrgUnitPath);
    }

    /**
     * Get BlockInheritance value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return bool|null
     */
    public function getBlockInheritance()
    {
        return isset($this->BlockInheritance) ? $this->BlockInheritance : null;
    }

    /**
     * Set BlockInheritance value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param bool $blockInheritance
     *
     * @return \StructType\OrgUnit
     */
    public function setBlockInheritance($blockInheritance = null)
    {
        if (is_null($blockInheritance) || (is_array($blockInheritance) && empty($blockInheritance))) {
            unset($this->BlockInheritance);
        } else {
            $this->BlockInheritance = $blockInheritance;
        }

        return $this;
    }

    /**
     * Get Description value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getDescription()
    {
        return isset($this->Description) ? $this->Description : null;
    }

    /**
     * Set Description value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $description
     *
     * @return \StructType\OrgUnit
     */
    public function setDescription($description = null)
    {
        // validation for constraint: string
        if (!is_null($description) && !is_string($description)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($description)), __LINE__);
        }
        if (is_null($description) || (is_array($description) && empty($description))) {
            unset($this->Description);
        } else {
            $this->Description = $description;
        }

        return $this;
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
     * @return \StructType\OrgUnit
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
     * @return \StructType\OrgUnit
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
     * Get Name value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getName()
    {
        return isset($this->Name) ? $this->Name : null;
    }

    /**
     * Set Name value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $name
     *
     * @return \StructType\OrgUnit
     */
    public function setName($name = null)
    {
        // validation for constraint: string
        if (!is_null($name) && !is_string($name)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($name)), __LINE__);
        }
        if (is_null($name) || (is_array($name) && empty($name))) {
            unset($this->Name);
        } else {
            $this->Name = $name;
        }

        return $this;
    }

    /**
     * Get OrgUnitId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOrgUnitId()
    {
        return isset($this->OrgUnitId) ? $this->OrgUnitId : null;
    }

    /**
     * Set OrgUnitId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $orgUnitId
     *
     * @return \StructType\OrgUnit
     */
    public function setOrgUnitId($orgUnitId = null)
    {
        // validation for constraint: string
        if (!is_null($orgUnitId) && !is_string($orgUnitId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($orgUnitId)), __LINE__);
        }
        if (is_null($orgUnitId) || (is_array($orgUnitId) && empty($orgUnitId))) {
            unset($this->OrgUnitId);
        } else {
            $this->OrgUnitId = $orgUnitId;
        }

        return $this;
    }

    /**
     * Get OrgUnitPath value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOrgUnitPath()
    {
        return isset($this->OrgUnitPath) ? $this->OrgUnitPath : null;
    }

    /**
     * Set OrgUnitPath value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $orgUnitPath
     *
     * @return \StructType\OrgUnit
     */
    public function setOrgUnitPath($orgUnitPath = null)
    {
        // validation for constraint: string
        if (!is_null($orgUnitPath) && !is_string($orgUnitPath)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($orgUnitPath)), __LINE__);
        }
        if (is_null($orgUnitPath) || (is_array($orgUnitPath) && empty($orgUnitPath))) {
            unset($this->OrgUnitPath);
        } else {
            $this->OrgUnitPath = $orgUnitPath;
        }

        return $this;
    }

    /**
     * Get ParentOrgUnitId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getParentOrgUnitId()
    {
        return isset($this->ParentOrgUnitId) ? $this->ParentOrgUnitId : null;
    }

    /**
     * Set ParentOrgUnitId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $parentOrgUnitId
     *
     * @return \StructType\OrgUnit
     */
    public function setParentOrgUnitId($parentOrgUnitId = null)
    {
        // validation for constraint: string
        if (!is_null($parentOrgUnitId) && !is_string($parentOrgUnitId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($parentOrgUnitId)), __LINE__);
        }
        if (is_null($parentOrgUnitId) || (is_array($parentOrgUnitId) && empty($parentOrgUnitId))) {
            unset($this->ParentOrgUnitId);
        } else {
            $this->ParentOrgUnitId = $parentOrgUnitId;
        }

        return $this;
    }

    /**
     * Get ParentOrgUnitPath value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getParentOrgUnitPath()
    {
        return isset($this->ParentOrgUnitPath) ? $this->ParentOrgUnitPath : null;
    }

    /**
     * Set ParentOrgUnitPath value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $parentOrgUnitPath
     *
     * @return \StructType\OrgUnit
     */
    public function setParentOrgUnitPath($parentOrgUnitPath = null)
    {
        // validation for constraint: string
        if (!is_null($parentOrgUnitPath) && !is_string($parentOrgUnitPath)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($parentOrgUnitPath)), __LINE__);
        }
        if (is_null($parentOrgUnitPath) || (is_array($parentOrgUnitPath) && empty($parentOrgUnitPath))) {
            unset($this->ParentOrgUnitPath);
        } else {
            $this->ParentOrgUnitPath = $parentOrgUnitPath;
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
     * @return \StructType\OrgUnit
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
