<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AFLink StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:AFLink.
 */
class AFLink extends AbstractStructBase
{
    /**
     * The AvoidFavorID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $AvoidFavorID;
    /**
     * The AvoidFavorType
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $AvoidFavorType;
    /**
     * The Comment
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Comment;
    /**
     * The ExtraInfo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\AFExtraInfo
     */
    public $ExtraInfo;
    /**
     * The Geometries
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfArrayOfArrayOfdouble
     */
    public $Geometries;
    /**
     * The LinkPoints
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfArrayOfint
     */
    public $LinkPoints;

    /**
     * Constructor method for AFLink.
     *
     * @uses AFLink::setAvoidFavorID()
     * @uses AFLink::setAvoidFavorType()
     * @uses AFLink::setComment()
     * @uses AFLink::setExtraInfo()
     * @uses AFLink::setGeometries()
     * @uses AFLink::setLinkPoints()
     *
     * @param int                                    $avoidFavorID
     * @param string                                 $avoidFavorType
     * @param string                                 $comment
     * @param \StructType\AFExtraInfo                $extraInfo
     * @param \ArrayType\ArrayOfArrayOfArrayOfdouble $geometries
     * @param \ArrayType\ArrayOfArrayOfint           $linkPoints
     */
    public function __construct($avoidFavorID = null, $avoidFavorType = null, $comment = null, \StructType\AFExtraInfo $extraInfo = null, \ArrayType\ArrayOfArrayOfArrayOfdouble $geometries = null, \ArrayType\ArrayOfArrayOfint $linkPoints = null)
    {
        $this
            ->setAvoidFavorID($avoidFavorID)
            ->setAvoidFavorType($avoidFavorType)
            ->setComment($comment)
            ->setExtraInfo($extraInfo)
            ->setGeometries($geometries)
            ->setLinkPoints($linkPoints);
    }

    /**
     * Get AvoidFavorID value.
     *
     * @return int|null
     */
    public function getAvoidFavorID()
    {
        return $this->AvoidFavorID;
    }

    /**
     * Set AvoidFavorID value.
     *
     * @param int $avoidFavorID
     *
     * @return \StructType\AFLink
     */
    public function setAvoidFavorID($avoidFavorID = null)
    {
        // validation for constraint: int
        if (!is_null($avoidFavorID) && !is_numeric($avoidFavorID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($avoidFavorID)), __LINE__);
        }
        $this->AvoidFavorID = $avoidFavorID;

        return $this;
    }

    /**
     * Get AvoidFavorType value.
     *
     * @return string|null
     */
    public function getAvoidFavorType()
    {
        return $this->AvoidFavorType;
    }

    /**
     * Set AvoidFavorType value.
     *
     * @uses \EnumType\AFType::valueIsValid()
     * @uses \EnumType\AFType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $avoidFavorType
     *
     * @return \StructType\AFLink
     */
    public function setAvoidFavorType($avoidFavorType = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\AFType::valueIsValid($avoidFavorType)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $avoidFavorType, implode(', ', \EnumType\AFType::getValidValues())), __LINE__);
        }
        $this->AvoidFavorType = $avoidFavorType;

        return $this;
    }

    /**
     * Get Comment value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getComment()
    {
        return isset($this->Comment) ? $this->Comment : null;
    }

    /**
     * Set Comment value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $comment
     *
     * @return \StructType\AFLink
     */
    public function setComment($comment = null)
    {
        // validation for constraint: string
        if (!is_null($comment) && !is_string($comment)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($comment)), __LINE__);
        }
        if (is_null($comment) || (is_array($comment) && empty($comment))) {
            unset($this->Comment);
        } else {
            $this->Comment = $comment;
        }

        return $this;
    }

    /**
     * Get ExtraInfo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\AFExtraInfo|null
     */
    public function getExtraInfo()
    {
        return isset($this->ExtraInfo) ? $this->ExtraInfo : null;
    }

    /**
     * Set ExtraInfo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\AFExtraInfo $extraInfo
     *
     * @return \StructType\AFLink
     */
    public function setExtraInfo(\StructType\AFExtraInfo $extraInfo = null)
    {
        if (is_null($extraInfo) || (is_array($extraInfo) && empty($extraInfo))) {
            unset($this->ExtraInfo);
        } else {
            $this->ExtraInfo = $extraInfo;
        }

        return $this;
    }

    /**
     * Get Geometries value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfArrayOfArrayOfdouble|null
     */
    public function getGeometries()
    {
        return isset($this->Geometries) ? $this->Geometries : null;
    }

    /**
     * Set Geometries value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfArrayOfArrayOfdouble $geometries
     *
     * @return \StructType\AFLink
     */
    public function setGeometries(\ArrayType\ArrayOfArrayOfArrayOfdouble $geometries = null)
    {
        if (is_null($geometries) || (is_array($geometries) && empty($geometries))) {
            unset($this->Geometries);
        } else {
            $this->Geometries = $geometries;
        }

        return $this;
    }

    /**
     * Get LinkPoints value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfArrayOfint|null
     */
    public function getLinkPoints()
    {
        return isset($this->LinkPoints) ? $this->LinkPoints : null;
    }

    /**
     * Set LinkPoints value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfArrayOfint $linkPoints
     *
     * @return \StructType\AFLink
     */
    public function setLinkPoints(\ArrayType\ArrayOfArrayOfint $linkPoints = null)
    {
        if (is_null($linkPoints) || (is_array($linkPoints) && empty($linkPoints))) {
            unset($this->LinkPoints);
        } else {
            $this->LinkPoints = $linkPoints;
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
     * @return \StructType\AFLink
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
