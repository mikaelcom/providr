<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KurulKomisyonTanimlariDVO StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KurulKomisyonTanimlariDVO.
 */
class KurulKomisyonTanimlariDVO extends AbstractStructBase
{
    /**
     * The Kod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Kod;
    /**
     * The TipKodu
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TipKodu;
    /**
     * The TipValue
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $TipValue;
    /**
     * The Value
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Value;

    /**
     * Constructor method for KurulKomisyonTanimlariDVO.
     *
     * @uses KurulKomisyonTanimlariDVO::setKod()
     * @uses KurulKomisyonTanimlariDVO::setTipKodu()
     * @uses KurulKomisyonTanimlariDVO::setTipValue()
     * @uses KurulKomisyonTanimlariDVO::setValue()
     *
     * @param string $kod
     * @param string $tipKodu
     * @param string $tipValue
     * @param string $value
     */
    public function __construct($kod = null, $tipKodu = null, $tipValue = null, $value = null)
    {
        $this
            ->setKod($kod)
            ->setTipKodu($tipKodu)
            ->setTipValue($tipValue)
            ->setValue($value);
    }

    /**
     * Get Kod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKod()
    {
        return isset($this->Kod) ? $this->Kod : null;
    }

    /**
     * Set Kod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kod
     *
     * @return \StructType\KurulKomisyonTanimlariDVO
     */
    public function setKod($kod = null)
    {
        // validation for constraint: string
        if (!is_null($kod) && !is_string($kod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kod)), __LINE__);
        }
        if (is_null($kod) || (is_array($kod) && empty($kod))) {
            unset($this->Kod);
        } else {
            $this->Kod = $kod;
        }

        return $this;
    }

    /**
     * Get TipKodu value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTipKodu()
    {
        return isset($this->TipKodu) ? $this->TipKodu : null;
    }

    /**
     * Set TipKodu value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tipKodu
     *
     * @return \StructType\KurulKomisyonTanimlariDVO
     */
    public function setTipKodu($tipKodu = null)
    {
        // validation for constraint: string
        if (!is_null($tipKodu) && !is_string($tipKodu)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tipKodu)), __LINE__);
        }
        if (is_null($tipKodu) || (is_array($tipKodu) && empty($tipKodu))) {
            unset($this->TipKodu);
        } else {
            $this->TipKodu = $tipKodu;
        }

        return $this;
    }

    /**
     * Get TipValue value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTipValue()
    {
        return isset($this->TipValue) ? $this->TipValue : null;
    }

    /**
     * Set TipValue value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tipValue
     *
     * @return \StructType\KurulKomisyonTanimlariDVO
     */
    public function setTipValue($tipValue = null)
    {
        // validation for constraint: string
        if (!is_null($tipValue) && !is_string($tipValue)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tipValue)), __LINE__);
        }
        if (is_null($tipValue) || (is_array($tipValue) && empty($tipValue))) {
            unset($this->TipValue);
        } else {
            $this->TipValue = $tipValue;
        }

        return $this;
    }

    /**
     * Get Value value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getValue()
    {
        return isset($this->Value) ? $this->Value : null;
    }

    /**
     * Set Value value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $value
     *
     * @return \StructType\KurulKomisyonTanimlariDVO
     */
    public function setValue($value = null)
    {
        // validation for constraint: string
        if (!is_null($value) && !is_string($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($value)), __LINE__);
        }
        if (is_null($value) || (is_array($value) && empty($value))) {
            unset($this->Value);
        } else {
            $this->Value = $value;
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
     * @return \StructType\KurulKomisyonTanimlariDVO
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
