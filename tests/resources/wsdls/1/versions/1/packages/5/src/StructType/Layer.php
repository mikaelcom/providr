<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Layer StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:Layer.
 */
class Layer extends AbstractStructBase
{
    /**
     * The Buffer
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Buffer;
    /**
     * The Image
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Image;
    /**
     * The Size
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $Size;
    /**
     * The Type
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $Type;

    /**
     * Constructor method for Layer.
     *
     * @uses Layer::setBuffer()
     * @uses Layer::setImage()
     * @uses Layer::setSize()
     * @uses Layer::setType()
     *
     * @param string $buffer
     * @param string $image
     * @param int    $size
     * @param string $type
     */
    public function __construct($buffer = null, $image = null, $size = null, $type = null)
    {
        $this
            ->setBuffer($buffer)
            ->setImage($image)
            ->setSize($size)
            ->setType($type);
    }

    /**
     * Get Buffer value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBuffer()
    {
        return isset($this->Buffer) ? $this->Buffer : null;
    }

    /**
     * Set Buffer value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $buffer
     *
     * @return \StructType\Layer
     */
    public function setBuffer($buffer = null)
    {
        // validation for constraint: string
        if (!is_null($buffer) && !is_string($buffer)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($buffer)), __LINE__);
        }
        if (is_null($buffer) || (is_array($buffer) && empty($buffer))) {
            unset($this->Buffer);
        } else {
            $this->Buffer = $buffer;
        }

        return $this;
    }

    /**
     * Get Image value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getImage()
    {
        return isset($this->Image) ? $this->Image : null;
    }

    /**
     * Set Image value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $image
     *
     * @return \StructType\Layer
     */
    public function setImage($image = null)
    {
        // validation for constraint: string
        if (!is_null($image) && !is_string($image)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($image)), __LINE__);
        }
        if (is_null($image) || (is_array($image) && empty($image))) {
            unset($this->Image);
        } else {
            $this->Image = $image;
        }

        return $this;
    }

    /**
     * Get Size value.
     *
     * @return int|null
     */
    public function getSize()
    {
        return $this->Size;
    }

    /**
     * Set Size value.
     *
     * @param int $size
     *
     * @return \StructType\Layer
     */
    public function setSize($size = null)
    {
        // validation for constraint: int
        if (!is_null($size) && !is_numeric($size)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($size)), __LINE__);
        }
        $this->Size = $size;

        return $this;
    }

    /**
     * Get Type value.
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->Type;
    }

    /**
     * Set Type value.
     *
     * @uses \EnumType\LayerType::valueIsValid()
     * @uses \EnumType\LayerType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $type
     *
     * @return \StructType\Layer
     */
    public function setType($type = null)
    {
        // validation for constraint: enumeration
        if (!\EnumType\LayerType::valueIsValid($type)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $type, implode(', ', \EnumType\LayerType::getValidValues())), __LINE__);
        }
        $this->Type = $type;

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
     * @return \StructType\Layer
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
