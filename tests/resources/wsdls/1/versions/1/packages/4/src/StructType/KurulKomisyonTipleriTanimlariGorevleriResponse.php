<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KurulKomisyonTipleriTanimlariGorevleriResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KurulKomisyonTipleriTanimlariGorevleriResponse.
 */
class KurulKomisyonTipleriTanimlariGorevleriResponse extends ResponseBase
{
    /**
     * The KurulKomisyonGorevleriDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfKurulKomisyonGorevleriDVO
     */
    public $KurulKomisyonGorevleriDVO;
    /**
     * The KurulKomisyonTanimlariDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfKurulKomisyonTanimlariDVO
     */
    public $KurulKomisyonTanimlariDVO;
    /**
     * The KurulKomisyonTipleriDVO
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfKurulKomisyonTipleriDVO
     */
    public $KurulKomisyonTipleriDVO;

    /**
     * Constructor method for KurulKomisyonTipleriTanimlariGorevleriResponse.
     *
     * @uses KurulKomisyonTipleriTanimlariGorevleriResponse::setKurulKomisyonGorevleriDVO()
     * @uses KurulKomisyonTipleriTanimlariGorevleriResponse::setKurulKomisyonTanimlariDVO()
     * @uses KurulKomisyonTipleriTanimlariGorevleriResponse::setKurulKomisyonTipleriDVO()
     *
     * @param \ArrayType\ArrayOfKurulKomisyonGorevleriDVO $kurulKomisyonGorevleriDVO
     * @param \ArrayType\ArrayOfKurulKomisyonTanimlariDVO $kurulKomisyonTanimlariDVO
     * @param \ArrayType\ArrayOfKurulKomisyonTipleriDVO   $kurulKomisyonTipleriDVO
     */
    public function __construct(\ArrayType\ArrayOfKurulKomisyonGorevleriDVO $kurulKomisyonGorevleriDVO = null, \ArrayType\ArrayOfKurulKomisyonTanimlariDVO $kurulKomisyonTanimlariDVO = null, \ArrayType\ArrayOfKurulKomisyonTipleriDVO $kurulKomisyonTipleriDVO = null)
    {
        $this
            ->setKurulKomisyonGorevleriDVO($kurulKomisyonGorevleriDVO)
            ->setKurulKomisyonTanimlariDVO($kurulKomisyonTanimlariDVO)
            ->setKurulKomisyonTipleriDVO($kurulKomisyonTipleriDVO);
    }

    /**
     * Get KurulKomisyonGorevleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfKurulKomisyonGorevleriDVO|null
     */
    public function getKurulKomisyonGorevleriDVO()
    {
        return isset($this->KurulKomisyonGorevleriDVO) ? $this->KurulKomisyonGorevleriDVO : null;
    }

    /**
     * Set KurulKomisyonGorevleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfKurulKomisyonGorevleriDVO $kurulKomisyonGorevleriDVO
     *
     * @return \StructType\KurulKomisyonTipleriTanimlariGorevleriResponse
     */
    public function setKurulKomisyonGorevleriDVO(\ArrayType\ArrayOfKurulKomisyonGorevleriDVO $kurulKomisyonGorevleriDVO = null)
    {
        if (is_null($kurulKomisyonGorevleriDVO) || (is_array($kurulKomisyonGorevleriDVO) && empty($kurulKomisyonGorevleriDVO))) {
            unset($this->KurulKomisyonGorevleriDVO);
        } else {
            $this->KurulKomisyonGorevleriDVO = $kurulKomisyonGorevleriDVO;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonTanimlariDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfKurulKomisyonTanimlariDVO|null
     */
    public function getKurulKomisyonTanimlariDVO()
    {
        return isset($this->KurulKomisyonTanimlariDVO) ? $this->KurulKomisyonTanimlariDVO : null;
    }

    /**
     * Set KurulKomisyonTanimlariDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfKurulKomisyonTanimlariDVO $kurulKomisyonTanimlariDVO
     *
     * @return \StructType\KurulKomisyonTipleriTanimlariGorevleriResponse
     */
    public function setKurulKomisyonTanimlariDVO(\ArrayType\ArrayOfKurulKomisyonTanimlariDVO $kurulKomisyonTanimlariDVO = null)
    {
        if (is_null($kurulKomisyonTanimlariDVO) || (is_array($kurulKomisyonTanimlariDVO) && empty($kurulKomisyonTanimlariDVO))) {
            unset($this->KurulKomisyonTanimlariDVO);
        } else {
            $this->KurulKomisyonTanimlariDVO = $kurulKomisyonTanimlariDVO;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonTipleriDVO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfKurulKomisyonTipleriDVO|null
     */
    public function getKurulKomisyonTipleriDVO()
    {
        return isset($this->KurulKomisyonTipleriDVO) ? $this->KurulKomisyonTipleriDVO : null;
    }

    /**
     * Set KurulKomisyonTipleriDVO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfKurulKomisyonTipleriDVO $kurulKomisyonTipleriDVO
     *
     * @return \StructType\KurulKomisyonTipleriTanimlariGorevleriResponse
     */
    public function setKurulKomisyonTipleriDVO(\ArrayType\ArrayOfKurulKomisyonTipleriDVO $kurulKomisyonTipleriDVO = null)
    {
        if (is_null($kurulKomisyonTipleriDVO) || (is_array($kurulKomisyonTipleriDVO) && empty($kurulKomisyonTipleriDVO))) {
            unset($this->KurulKomisyonTipleriDVO);
        } else {
            $this->KurulKomisyonTipleriDVO = $kurulKomisyonTipleriDVO;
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
     * @return \StructType\KurulKomisyonTipleriTanimlariGorevleriResponse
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
