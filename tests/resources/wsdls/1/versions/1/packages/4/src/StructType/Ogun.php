<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Ogun StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:Ogun.
 */
class Ogun extends AbstractStructBase
{
    /**
     * The OgunAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OgunAdi;
    /**
     * The Yemekler
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Yemekler;

    /**
     * Constructor method for Ogun.
     *
     * @uses Ogun::setOgunAdi()
     * @uses Ogun::setYemekler()
     *
     * @param string $ogunAdi
     * @param string $yemekler
     */
    public function __construct($ogunAdi = null, $yemekler = null)
    {
        $this
            ->setOgunAdi($ogunAdi)
            ->setYemekler($yemekler);
    }

    /**
     * Get OgunAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOgunAdi()
    {
        return isset($this->OgunAdi) ? $this->OgunAdi : null;
    }

    /**
     * Set OgunAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ogunAdi
     *
     * @return \StructType\Ogun
     */
    public function setOgunAdi($ogunAdi = null)
    {
        // validation for constraint: string
        if (!is_null($ogunAdi) && !is_string($ogunAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ogunAdi)), __LINE__);
        }
        if (is_null($ogunAdi) || (is_array($ogunAdi) && empty($ogunAdi))) {
            unset($this->OgunAdi);
        } else {
            $this->OgunAdi = $ogunAdi;
        }

        return $this;
    }

    /**
     * Get Yemekler value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getYemekler()
    {
        return isset($this->Yemekler) ? $this->Yemekler : null;
    }

    /**
     * Set Yemekler value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $yemekler
     *
     * @return \StructType\Ogun
     */
    public function setYemekler($yemekler = null)
    {
        // validation for constraint: string
        if (!is_null($yemekler) && !is_string($yemekler)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($yemekler)), __LINE__);
        }
        if (is_null($yemekler) || (is_array($yemekler) && empty($yemekler))) {
            unset($this->Yemekler);
        } else {
            $this->Yemekler = $yemekler;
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
     * @return \StructType\Ogun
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
