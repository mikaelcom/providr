<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for UserName StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:UserName.
 */
class UserName extends AbstractStructBase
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
     * The FamilyName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $FamilyName;
    /**
     * The FullName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $FullName;
    /**
     * The GivenName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GivenName;

    /**
     * Constructor method for UserName.
     *
     * @uses UserName::setETag()
     * @uses UserName::setFamilyName()
     * @uses UserName::setFullName()
     * @uses UserName::setGivenName()
     *
     * @param string $eTag
     * @param string $familyName
     * @param string $fullName
     * @param string $givenName
     */
    public function __construct($eTag = null, $familyName = null, $fullName = null, $givenName = null)
    {
        $this
            ->setETag($eTag)
            ->setFamilyName($familyName)
            ->setFullName($fullName)
            ->setGivenName($givenName);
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
     * @return \StructType\UserName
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
     * Get FamilyName value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getFamilyName()
    {
        return isset($this->FamilyName) ? $this->FamilyName : null;
    }

    /**
     * Set FamilyName value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $familyName
     *
     * @return \StructType\UserName
     */
    public function setFamilyName($familyName = null)
    {
        // validation for constraint: string
        if (!is_null($familyName) && !is_string($familyName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($familyName)), __LINE__);
        }
        if (is_null($familyName) || (is_array($familyName) && empty($familyName))) {
            unset($this->FamilyName);
        } else {
            $this->FamilyName = $familyName;
        }

        return $this;
    }

    /**
     * Get FullName value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getFullName()
    {
        return isset($this->FullName) ? $this->FullName : null;
    }

    /**
     * Set FullName value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $fullName
     *
     * @return \StructType\UserName
     */
    public function setFullName($fullName = null)
    {
        // validation for constraint: string
        if (!is_null($fullName) && !is_string($fullName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($fullName)), __LINE__);
        }
        if (is_null($fullName) || (is_array($fullName) && empty($fullName))) {
            unset($this->FullName);
        } else {
            $this->FullName = $fullName;
        }

        return $this;
    }

    /**
     * Get GivenName value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGivenName()
    {
        return isset($this->GivenName) ? $this->GivenName : null;
    }

    /**
     * Set GivenName value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $givenName
     *
     * @return \StructType\UserName
     */
    public function setGivenName($givenName = null)
    {
        // validation for constraint: string
        if (!is_null($givenName) && !is_string($givenName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($givenName)), __LINE__);
        }
        if (is_null($givenName) || (is_array($givenName) && empty($givenName))) {
            unset($this->GivenName);
        } else {
            $this->GivenName = $givenName;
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
     * @return \StructType\UserName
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
