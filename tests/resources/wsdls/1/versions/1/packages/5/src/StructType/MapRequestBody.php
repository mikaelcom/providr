<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for MapRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:MapRequestBody.
 */
class MapRequestBody extends AbstractStructBase
{
    /**
     * The Viewport
     * Meta informations extracted from the WSDL
     * - nillable: true.
     *
     * @var \StructType\MapViewport
     */
    public $Viewport;
    /**
     * The Projection
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $Projection;
    /**
     * The Style
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $Style;
    /**
     * The ImageOption
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $ImageOption;
    /**
     * The Width
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $Width;
    /**
     * The Height
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $Height;
    /**
     * The Drawers
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfDrawerType
     */
    public $Drawers;
    /**
     * The LegendDrawer
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfLegend
     */
    public $LegendDrawer;
    /**
     * The GeometryDrawer
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGeometry
     */
    public $GeometryDrawer;
    /**
     * The PinDrawer
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\PinDrawer
     */
    public $PinDrawer;
    /**
     * The PinCategories
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfPinCategory
     */
    public $PinCategories;
    /**
     * The TrafficDrawer
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\TrafficDrawer
     */
    public $TrafficDrawer;
    /**
     * The MapLayering
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $MapLayering;
    /**
     * The Language
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Language;
    /**
     * The ImageSource
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ImageSource;

    /**
     * Constructor method for MapRequestBody.
     *
     * @uses MapRequestBody::setViewport()
     * @uses MapRequestBody::setProjection()
     * @uses MapRequestBody::setStyle()
     * @uses MapRequestBody::setImageOption()
     * @uses MapRequestBody::setWidth()
     * @uses MapRequestBody::setHeight()
     * @uses MapRequestBody::setDrawers()
     * @uses MapRequestBody::setLegendDrawer()
     * @uses MapRequestBody::setGeometryDrawer()
     * @uses MapRequestBody::setPinDrawer()
     * @uses MapRequestBody::setPinCategories()
     * @uses MapRequestBody::setTrafficDrawer()
     * @uses MapRequestBody::setMapLayering()
     * @uses MapRequestBody::setLanguage()
     * @uses MapRequestBody::setImageSource()
     *
     * @param \StructType\MapViewport       $viewport
     * @param string                        $projection
     * @param string                        $style
     * @param string                        $imageOption
     * @param int                           $width
     * @param int                           $height
     * @param \ArrayType\ArrayOfDrawerType  $drawers
     * @param \ArrayType\ArrayOfLegend      $legendDrawer
     * @param \ArrayType\ArrayOfGeometry    $geometryDrawer
     * @param \StructType\PinDrawer         $pinDrawer
     * @param \ArrayType\ArrayOfPinCategory $pinCategories
     * @param \StructType\TrafficDrawer     $trafficDrawer
     * @param string                        $mapLayering
     * @param string                        $language
     * @param string                        $imageSource
     */
    public function __construct(\StructType\MapViewport $viewport = null, $projection = null, $style = null, $imageOption = null, $width = null, $height = null, \ArrayType\ArrayOfDrawerType $drawers = null, \ArrayType\ArrayOfLegend $legendDrawer = null, \ArrayType\ArrayOfGeometry $geometryDrawer = null, \StructType\PinDrawer $pinDrawer = null, \ArrayType\ArrayOfPinCategory $pinCategories = null, \StructType\TrafficDrawer $trafficDrawer = null, $mapLayering = null, $language = null, $imageSource = null)
    {
        $this
            ->setViewport($viewport)
            ->setProjection($projection)
            ->setStyle($style)
            ->setImageOption($imageOption)
            ->setWidth($width)
            ->setHeight($height)
            ->setDrawers($drawers)
            ->setLegendDrawer($legendDrawer)
            ->setGeometryDrawer($geometryDrawer)
            ->setPinDrawer($pinDrawer)
            ->setPinCategories($pinCategories)
            ->setTrafficDrawer($trafficDrawer)
            ->setMapLayering($mapLayering)
            ->setLanguage($language)
            ->setImageSource($imageSource);
    }

    /**
     * Get Viewport value.
     *
     * @return \StructType\MapViewport|null
     */
    public function getViewport()
    {
        return $this->Viewport;
    }

    /**
     * Set Viewport value.
     *
     * @param \StructType\MapViewport $viewport
     *
     * @return \StructType\MapRequestBody
     */
    public function setViewport(\StructType\MapViewport $viewport = null)
    {
        $this->Viewport = $viewport;

        return $this;
    }

    /**
     * Get Projection value.
     *
     * @return string|null
     */
    public function getProjection()
    {
        return $this->Projection;
    }

    /**
     * Set Projection value.
     *
     * @uses \EnumType\ProjectionType::valueIsValid()
     * @uses \EnumType\ProjectionType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $projection
     *
     * @return \StructType\MapRequestBody
     */
    public function setProjection($projection = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\ProjectionType::valueIsValid($projection)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $projection, implode(', ', \EnumType\ProjectionType::getValidValues())), __LINE__);
        }
        $this->Projection = $projection;

        return $this;
    }

    /**
     * Get Style value.
     *
     * @return string|null
     */
    public function getStyle()
    {
        return $this->Style;
    }

    /**
     * Set Style value.
     *
     * @uses \EnumType\MapStyle::valueIsValid()
     * @uses \EnumType\MapStyle::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $style
     *
     * @return \StructType\MapRequestBody
     */
    public function setStyle($style = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\MapStyle::valueIsValid($style)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $style, implode(', ', \EnumType\MapStyle::getValidValues())), __LINE__);
        }
        $this->Style = $style;

        return $this;
    }

    /**
     * Get ImageOption value.
     *
     * @return string|null
     */
    public function getImageOption()
    {
        return $this->ImageOption;
    }

    /**
     * Set ImageOption value.
     *
     * @uses \EnumType\MapImageOption::valueIsValid()
     * @uses \EnumType\MapImageOption::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $imageOption
     *
     * @return \StructType\MapRequestBody
     */
    public function setImageOption($imageOption = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\MapImageOption::valueIsValid($imageOption)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $imageOption, implode(', ', \EnumType\MapImageOption::getValidValues())), __LINE__);
        }
        $this->ImageOption = $imageOption;

        return $this;
    }

    /**
     * Get Width value.
     *
     * @return int|null
     */
    public function getWidth()
    {
        return $this->Width;
    }

    /**
     * Set Width value.
     *
     * @param int $width
     *
     * @return \StructType\MapRequestBody
     */
    public function setWidth($width = null)
    {
        // validation for constraint: int
        if (!is_null($width) && !is_numeric($width)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($width)), __LINE__);
        }
        $this->Width = $width;

        return $this;
    }

    /**
     * Get Height value.
     *
     * @return int|null
     */
    public function getHeight()
    {
        return $this->Height;
    }

    /**
     * Set Height value.
     *
     * @param int $height
     *
     * @return \StructType\MapRequestBody
     */
    public function setHeight($height = null)
    {
        // validation for constraint: int
        if (!is_null($height) && !is_numeric($height)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($height)), __LINE__);
        }
        $this->Height = $height;

        return $this;
    }

    /**
     * Get Drawers value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfDrawerType|null
     */
    public function getDrawers()
    {
        return isset($this->Drawers) ? $this->Drawers : null;
    }

    /**
     * Set Drawers value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfDrawerType $drawers
     *
     * @return \StructType\MapRequestBody
     */
    public function setDrawers(\ArrayType\ArrayOfDrawerType $drawers = null)
    {
        if (is_null($drawers) || (is_array($drawers) && empty($drawers))) {
            unset($this->Drawers);
        } else {
            $this->Drawers = $drawers;
        }

        return $this;
    }

    /**
     * Get LegendDrawer value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfLegend|null
     */
    public function getLegendDrawer()
    {
        return isset($this->LegendDrawer) ? $this->LegendDrawer : null;
    }

    /**
     * Set LegendDrawer value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfLegend $legendDrawer
     *
     * @return \StructType\MapRequestBody
     */
    public function setLegendDrawer(\ArrayType\ArrayOfLegend $legendDrawer = null)
    {
        if (is_null($legendDrawer) || (is_array($legendDrawer) && empty($legendDrawer))) {
            unset($this->LegendDrawer);
        } else {
            $this->LegendDrawer = $legendDrawer;
        }

        return $this;
    }

    /**
     * Get GeometryDrawer value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGeometry|null
     */
    public function getGeometryDrawer()
    {
        return isset($this->GeometryDrawer) ? $this->GeometryDrawer : null;
    }

    /**
     * Set GeometryDrawer value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGeometry $geometryDrawer
     *
     * @return \StructType\MapRequestBody
     */
    public function setGeometryDrawer(\ArrayType\ArrayOfGeometry $geometryDrawer = null)
    {
        if (is_null($geometryDrawer) || (is_array($geometryDrawer) && empty($geometryDrawer))) {
            unset($this->GeometryDrawer);
        } else {
            $this->GeometryDrawer = $geometryDrawer;
        }

        return $this;
    }

    /**
     * Get PinDrawer value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\PinDrawer|null
     */
    public function getPinDrawer()
    {
        return isset($this->PinDrawer) ? $this->PinDrawer : null;
    }

    /**
     * Set PinDrawer value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\PinDrawer $pinDrawer
     *
     * @return \StructType\MapRequestBody
     */
    public function setPinDrawer(\StructType\PinDrawer $pinDrawer = null)
    {
        if (is_null($pinDrawer) || (is_array($pinDrawer) && empty($pinDrawer))) {
            unset($this->PinDrawer);
        } else {
            $this->PinDrawer = $pinDrawer;
        }

        return $this;
    }

    /**
     * Get PinCategories value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfPinCategory|null
     */
    public function getPinCategories()
    {
        return isset($this->PinCategories) ? $this->PinCategories : null;
    }

    /**
     * Set PinCategories value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfPinCategory $pinCategories
     *
     * @return \StructType\MapRequestBody
     */
    public function setPinCategories(\ArrayType\ArrayOfPinCategory $pinCategories = null)
    {
        if (is_null($pinCategories) || (is_array($pinCategories) && empty($pinCategories))) {
            unset($this->PinCategories);
        } else {
            $this->PinCategories = $pinCategories;
        }

        return $this;
    }

    /**
     * Get TrafficDrawer value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\TrafficDrawer|null
     */
    public function getTrafficDrawer()
    {
        return isset($this->TrafficDrawer) ? $this->TrafficDrawer : null;
    }

    /**
     * Set TrafficDrawer value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\TrafficDrawer $trafficDrawer
     *
     * @return \StructType\MapRequestBody
     */
    public function setTrafficDrawer(\StructType\TrafficDrawer $trafficDrawer = null)
    {
        if (is_null($trafficDrawer) || (is_array($trafficDrawer) && empty($trafficDrawer))) {
            unset($this->TrafficDrawer);
        } else {
            $this->TrafficDrawer = $trafficDrawer;
        }

        return $this;
    }

    /**
     * Get MapLayering value.
     *
     * @return string|null
     */
    public function getMapLayering()
    {
        return $this->MapLayering;
    }

    /**
     * Set MapLayering value.
     *
     * @uses \EnumType\MapLayering::valueIsValid()
     * @uses \EnumType\MapLayering::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $mapLayering
     *
     * @return \StructType\MapRequestBody
     */
    public function setMapLayering($mapLayering = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\MapLayering::valueIsValid($mapLayering)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $mapLayering, implode(', ', \EnumType\MapLayering::getValidValues())), __LINE__);
        }
        $this->MapLayering = $mapLayering;

        return $this;
    }

    /**
     * Get Language value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getLanguage()
    {
        return isset($this->Language) ? $this->Language : null;
    }

    /**
     * Set Language value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $language
     *
     * @return \StructType\MapRequestBody
     */
    public function setLanguage($language = null)
    {
        // validation for constraint: string
        if (!is_null($language) && !is_string($language)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($language)), __LINE__);
        }
        if (is_null($language) || (is_array($language) && empty($language))) {
            unset($this->Language);
        } else {
            $this->Language = $language;
        }

        return $this;
    }

    /**
     * Get ImageSource value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getImageSource()
    {
        return isset($this->ImageSource) ? $this->ImageSource : null;
    }

    /**
     * Set ImageSource value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @uses \EnumType\BackgroundImageProvider::valueIsValid()
     * @uses \EnumType\BackgroundImageProvider::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $imageSource
     *
     * @return \StructType\MapRequestBody
     */
    public function setImageSource($imageSource = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\BackgroundImageProvider::valueIsValid($imageSource)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $imageSource, implode(', ', \EnumType\BackgroundImageProvider::getValidValues())), __LINE__);
        }
        if (is_null($imageSource) || (is_array($imageSource) && empty($imageSource))) {
            unset($this->ImageSource);
        } else {
            $this->ImageSource = $imageSource;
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
     * @return \StructType\MapRequestBody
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
