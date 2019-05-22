<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GorevlendirmelerPersonelResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GorevlendirmelerPersonelResponse.
 */
class GorevlendirmelerPersonelResponse extends ResponseBase
{
    /**
     * The GorevlendirmelerDetayDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfGorevlendirmelerDetayDVO
     */
    public $GorevlendirmelerDetayDVO;

    /**
     * Constructor method for GorevlendirmelerPersonelResponse.
     *
     * @uses GorevlendirmelerPersonelResponse::setGorevlendirmelerDetayDVO()
     *
     * @param \ArrayType\ArrayOfGorevlendirmelerDetayDVO $gorevlendirmelerDetayDVO
     */
    public function __construct(\ArrayType\ArrayOfGorevlendirmelerDetayDVO $gorevlendirmelerDetayDVO = null)
    {
        $this
            ->setGorevlendirmelerDetayDVO($gorevlendirmelerDetayDVO);
    }

    /**
     * Get GorevlendirmelerDetayDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfGorevlendirmelerDetayDVO|null
     */
    public function getGorevlendirmelerDetayDVO()
    {
        return isset($this->GorevlendirmelerDetayDVO) ? $this->GorevlendirmelerDetayDVO : null;
    }

    /**
     * Set GorevlendirmelerDetayDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfGorevlendirmelerDetayDVO $gorevlendirmelerDetayDVO
     *
     * @return \StructType\GorevlendirmelerPersonelResponse
     */
    public function setGorevlendirmelerDetayDVO(\ArrayType\ArrayOfGorevlendirmelerDetayDVO $gorevlendirmelerDetayDVO = null)
    {
        if (is_null($gorevlendirmelerDetayDVO) || (is_array($gorevlendirmelerDetayDVO) && empty($gorevlendirmelerDetayDVO))) {
            unset($this->GorevlendirmelerDetayDVO);
        } else {
            $this->GorevlendirmelerDetayDVO = $gorevlendirmelerDetayDVO;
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
     * @return \StructType\GorevlendirmelerPersonelResponse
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
