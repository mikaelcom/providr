<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AddCustomDataSetRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:AddCustomDataSetRequestBody.
 */
class AddCustomDataSetRequestBody extends AbstractStructBase
{
    /**
     * The SetName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SetName;
    /**
     * The SetTag
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SetTag;

    /**
     * Constructor method for AddCustomDataSetRequestBody.
     *
     * @uses AddCustomDataSetRequestBody::setSetName()
     * @uses AddCustomDataSetRequestBody::setSetTag()
     *
     * @param string $setName
     * @param string $setTag
     */
    public function __construct($setName = null, $setTag = null)
    {
        $this
            ->setSetName($setName)
            ->setSetTag($setTag);
    }

    /**
     * Get SetName value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSetName()
    {
        return isset($this->SetName) ? $this->SetName : null;
    }

    /**
     * Set SetName value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $setName
     *
     * @return \StructType\AddCustomDataSetRequestBody
     */
    public function setSetName($setName = null)
    {
        // validation for constraint: string
        if (!is_null($setName) && !is_string($setName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($setName)), __LINE__);
        }
        if (is_null($setName) || (is_array($setName) && empty($setName))) {
            unset($this->SetName);
        } else {
            $this->SetName = $setName;
        }

        return $this;
    }

    /**
     * Get SetTag value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSetTag()
    {
        return isset($this->SetTag) ? $this->SetTag : null;
    }

    /**
     * Set SetTag value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $setTag
     *
     * @return \StructType\AddCustomDataSetRequestBody
     */
    public function setSetTag($setTag = null)
    {
        // validation for constraint: string
        if (!is_null($setTag) && !is_string($setTag)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($setTag)), __LINE__);
        }
        if (is_null($setTag) || (is_array($setTag) && empty($setTag))) {
            unset($this->SetTag);
        } else {
            $this->SetTag = $setTag;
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
     * @return \StructType\AddCustomDataSetRequestBody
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
