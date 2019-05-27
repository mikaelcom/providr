<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BirimTipleriResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:BirimTipleriResponse.
 */
class BirimTipleriResponse extends ResponseBase
{
    /**
     * The BirimTipleriDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfBirimTipleriDVO
     */
    public $BirimTipleriDVO;

    /**
     * Constructor method for BirimTipleriResponse.
     *
     * @uses BirimTipleriResponse::setBirimTipleriDVO()
     *
     * @param \ArrayType\ArrayOfBirimTipleriDVO $birimTipleriDVO
     */
    public function __construct(\ArrayType\ArrayOfBirimTipleriDVO $birimTipleriDVO = null)
    {
        $this
            ->setBirimTipleriDVO($birimTipleriDVO);
    }

    /**
     * Get BirimTipleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfBirimTipleriDVO|null
     */
    public function getBirimTipleriDVO()
    {
        return isset($this->BirimTipleriDVO) ? $this->BirimTipleriDVO : null;
    }

    /**
     * Set BirimTipleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfBirimTipleriDVO $birimTipleriDVO
     *
     * @return \StructType\BirimTipleriResponse
     */
    public function setBirimTipleriDVO(\ArrayType\ArrayOfBirimTipleriDVO $birimTipleriDVO = null)
    {
        if (is_null($birimTipleriDVO) || (is_array($birimTipleriDVO) && empty($birimTipleriDVO))) {
            unset($this->BirimTipleriDVO);
        } else {
            $this->BirimTipleriDVO = $birimTipleriDVO;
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
     * @return \StructType\BirimTipleriResponse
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
