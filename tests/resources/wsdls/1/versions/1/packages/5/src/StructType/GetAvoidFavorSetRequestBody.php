<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetAvoidFavorSetRequestBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GetAvoidFavorSetRequestBody.
 */
class GetAvoidFavorSetRequestBody extends CustomDataSetRequestBody
{
    /**
     * The Detail
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $Detail;

    /**
     * Constructor method for GetAvoidFavorSetRequestBody.
     *
     * @uses GetAvoidFavorSetRequestBody::setDetail()
     *
     * @param bool $detail
     */
    public function __construct($detail = null)
    {
        $this
            ->setDetail($detail);
    }

    /**
     * Get Detail value.
     *
     * @return bool|null
     */
    public function getDetail()
    {
        return $this->Detail;
    }

    /**
     * Set Detail value.
     *
     * @param bool $detail
     *
     * @return \StructType\GetAvoidFavorSetRequestBody
     */
    public function setDetail($detail = null)
    {
        $this->Detail = $detail;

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
     * @return \StructType\GetAvoidFavorSetRequestBody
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
