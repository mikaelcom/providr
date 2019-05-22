<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GorevlendirmeMaddeleriResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GorevlendirmeMaddeleriResponse.
 */
class GorevlendirmeMaddeleriResponse extends ResponseBase
{
    /**
     * The GorevlendirmeMaddeleriDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGorevlendirmeMaddeleriDVO
     */
    public $GorevlendirmeMaddeleriDVO;

    /**
     * Constructor method for GorevlendirmeMaddeleriResponse.
     *
     * @uses GorevlendirmeMaddeleriResponse::setGorevlendirmeMaddeleriDVO()
     *
     * @param \ArrayType\ArrayOfGorevlendirmeMaddeleriDVO $gorevlendirmeMaddeleriDVO
     */
    public function __construct(\ArrayType\ArrayOfGorevlendirmeMaddeleriDVO $gorevlendirmeMaddeleriDVO = null)
    {
        $this
            ->setGorevlendirmeMaddeleriDVO($gorevlendirmeMaddeleriDVO);
    }

    /**
     * Get GorevlendirmeMaddeleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGorevlendirmeMaddeleriDVO|null
     */
    public function getGorevlendirmeMaddeleriDVO()
    {
        return isset($this->GorevlendirmeMaddeleriDVO) ? $this->GorevlendirmeMaddeleriDVO : null;
    }

    /**
     * Set GorevlendirmeMaddeleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGorevlendirmeMaddeleriDVO $gorevlendirmeMaddeleriDVO
     *
     * @return \StructType\GorevlendirmeMaddeleriResponse
     */
    public function setGorevlendirmeMaddeleriDVO(\ArrayType\ArrayOfGorevlendirmeMaddeleriDVO $gorevlendirmeMaddeleriDVO = null)
    {
        if (is_null($gorevlendirmeMaddeleriDVO) || (is_array($gorevlendirmeMaddeleriDVO) && empty($gorevlendirmeMaddeleriDVO))) {
            unset($this->GorevlendirmeMaddeleriDVO);
        } else {
            $this->GorevlendirmeMaddeleriDVO = $gorevlendirmeMaddeleriDVO;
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
     * @return \StructType\GorevlendirmeMaddeleriResponse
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
