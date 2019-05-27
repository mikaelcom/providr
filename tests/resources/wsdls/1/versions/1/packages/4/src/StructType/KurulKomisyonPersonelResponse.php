<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KurulKomisyonPersonelResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KurulKomisyonPersonelResponse.
 */
class KurulKomisyonPersonelResponse extends ResponseBase
{
    /**
     * The KurulKomisyonDetayDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfKurulKomisyonDetayDVO
     */
    public $KurulKomisyonDetayDVO;

    /**
     * Constructor method for KurulKomisyonPersonelResponse.
     *
     * @uses KurulKomisyonPersonelResponse::setKurulKomisyonDetayDVO()
     *
     * @param \ArrayType\ArrayOfKurulKomisyonDetayDVO $kurulKomisyonDetayDVO
     */
    public function __construct(\ArrayType\ArrayOfKurulKomisyonDetayDVO $kurulKomisyonDetayDVO = null)
    {
        $this
            ->setKurulKomisyonDetayDVO($kurulKomisyonDetayDVO);
    }

    /**
     * Get KurulKomisyonDetayDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfKurulKomisyonDetayDVO|null
     */
    public function getKurulKomisyonDetayDVO()
    {
        return isset($this->KurulKomisyonDetayDVO) ? $this->KurulKomisyonDetayDVO : null;
    }

    /**
     * Set KurulKomisyonDetayDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfKurulKomisyonDetayDVO $kurulKomisyonDetayDVO
     *
     * @return \StructType\KurulKomisyonPersonelResponse
     */
    public function setKurulKomisyonDetayDVO(\ArrayType\ArrayOfKurulKomisyonDetayDVO $kurulKomisyonDetayDVO = null)
    {
        if (is_null($kurulKomisyonDetayDVO) || (is_array($kurulKomisyonDetayDVO) && empty($kurulKomisyonDetayDVO))) {
            unset($this->KurulKomisyonDetayDVO);
        } else {
            $this->KurulKomisyonDetayDVO = $kurulKomisyonDetayDVO;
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
     * @return \StructType\KurulKomisyonPersonelResponse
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
