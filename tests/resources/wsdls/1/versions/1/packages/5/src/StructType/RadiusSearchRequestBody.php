<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for RadiusSearchRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:RadiusSearchRequestBody.
 */
class RadiusSearchRequestBody extends AbstractStructBase
{
    /**
     * The CenterPoint
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Location
     */
    public $CenterPoint;
    /**
     * The Radius
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Distance
     */
    public $Radius;
    /**
     * The POICategories
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $POICategories;
    /**
     * The NameFilter
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $NameFilter;

    /**
     * Constructor method for RadiusSearchRequestBody.
     *
     * @uses RadiusSearchRequestBody::setCenterPoint()
     * @uses RadiusSearchRequestBody::setRadius()
     * @uses RadiusSearchRequestBody::setPOICategories()
     * @uses RadiusSearchRequestBody::setNameFilter()
     *
     * @param \StructType\Location $centerPoint
     * @param \StructType\Distance $radius
     * @param string               $pOICategories
     * @param string               $nameFilter
     */
    public function __construct(\StructType\Location $centerPoint = null, \StructType\Distance $radius = null, $pOICategories = null, $nameFilter = null)
    {
        $this
            ->setCenterPoint($centerPoint)
            ->setRadius($radius)
            ->setPOICategories($pOICategories)
            ->setNameFilter($nameFilter);
    }

    /**
     * Get CenterPoint value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Location|null
     */
    public function getCenterPoint()
    {
        return isset($this->CenterPoint) ? $this->CenterPoint : null;
    }

    /**
     * Set CenterPoint value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\Location $centerPoint
     *
     * @return \StructType\RadiusSearchRequestBody
     */
    public function setCenterPoint(\StructType\Location $centerPoint = null)
    {
        if (is_null($centerPoint) || (is_array($centerPoint) && empty($centerPoint))) {
            unset($this->CenterPoint);
        } else {
            $this->CenterPoint = $centerPoint;
        }

        return $this;
    }

    /**
     * Get Radius value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Distance|null
     */
    public function getRadius()
    {
        return isset($this->Radius) ? $this->Radius : null;
    }

    /**
     * Set Radius value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\Distance $radius
     *
     * @return \StructType\RadiusSearchRequestBody
     */
    public function setRadius(\StructType\Distance $radius = null)
    {
        if (is_null($radius) || (is_array($radius) && empty($radius))) {
            unset($this->Radius);
        } else {
            $this->Radius = $radius;
        }

        return $this;
    }

    /**
     * Get POICategories value.
     *
     * @return string|null
     */
    public function getPOICategories()
    {
        return $this->POICategories;
    }

    /**
     * Set POICategories value.
     *
     * @uses \EnumType\POIType::valueIsValid()
     * @uses \EnumType\POIType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $pOICategories
     *
     * @return \StructType\RadiusSearchRequestBody
     */
    public function setPOICategories($pOICategories = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\POIType::valueIsValid($pOICategories)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $pOICategories, implode(', ', \EnumType\POIType::getValidValues())), __LINE__);
        }
        $this->POICategories = $pOICategories;

        return $this;
    }

    /**
     * Get NameFilter value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getNameFilter()
    {
        return isset($this->NameFilter) ? $this->NameFilter : null;
    }

    /**
     * Set NameFilter value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $nameFilter
     *
     * @return \StructType\RadiusSearchRequestBody
     */
    public function setNameFilter($nameFilter = null)
    {
        // validation for constraint: string
        if (!is_null($nameFilter) && !is_string($nameFilter)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($nameFilter)), __LINE__);
        }
        if (is_null($nameFilter) || (is_array($nameFilter) && empty($nameFilter))) {
            unset($this->NameFilter);
        } else {
            $this->NameFilter = $nameFilter;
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
     * @return \StructType\RadiusSearchRequestBody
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
