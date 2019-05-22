<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for UserNameRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:UserNameRequest.
 */
class UserNameRequest extends AbstractStructBase
{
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
     * Constructor method for UserNameRequest.
     *
     * @uses UserNameRequest::setFamilyName()
     * @uses UserNameRequest::setFullName()
     * @uses UserNameRequest::setGivenName()
     *
     * @param string $familyName
     * @param string $fullName
     * @param string $givenName
     */
    public function __construct($familyName = null, $fullName = null, $givenName = null)
    {
        $this
            ->setFamilyName($familyName)
            ->setFullName($fullName)
            ->setGivenName($givenName);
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
     * @return \StructType\UserNameRequest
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
     * @return \StructType\UserNameRequest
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
     * @return \StructType\UserNameRequest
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
     * @return \StructType\UserNameRequest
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
