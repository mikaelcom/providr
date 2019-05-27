<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KurulKomisyonDetayDVO StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KurulKomisyonDetayDVO.
 */
class KurulKomisyonDetayDVO extends AbstractStructBase
{
    /**
     * The AdSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $AdSoyad;
    /**
     * The Birim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Birim;
    /**
     * The KurulKomisyonGorevKod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonGorevKod;
    /**
     * The KurulKomisyonGorevValue
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonGorevValue;
    /**
     * The KurulKomisyonTanimKod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonTanimKod;
    /**
     * The KurulKomisyonTanimValue
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonTanimValue;
    /**
     * The KurulKomisyonTipKod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonTipKod;
    /**
     * The KurulKomisyonTipValue
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulKomisyonTipValue;
    /**
     * The Unvan
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Unvan;

    /**
     * Constructor method for KurulKomisyonDetayDVO.
     *
     * @uses KurulKomisyonDetayDVO::setAdSoyad()
     * @uses KurulKomisyonDetayDVO::setBirim()
     * @uses KurulKomisyonDetayDVO::setKurulKomisyonGorevKod()
     * @uses KurulKomisyonDetayDVO::setKurulKomisyonGorevValue()
     * @uses KurulKomisyonDetayDVO::setKurulKomisyonTanimKod()
     * @uses KurulKomisyonDetayDVO::setKurulKomisyonTanimValue()
     * @uses KurulKomisyonDetayDVO::setKurulKomisyonTipKod()
     * @uses KurulKomisyonDetayDVO::setKurulKomisyonTipValue()
     * @uses KurulKomisyonDetayDVO::setUnvan()
     *
     * @param string $adSoyad
     * @param string $birim
     * @param string $kurulKomisyonGorevKod
     * @param string $kurulKomisyonGorevValue
     * @param string $kurulKomisyonTanimKod
     * @param string $kurulKomisyonTanimValue
     * @param string $kurulKomisyonTipKod
     * @param string $kurulKomisyonTipValue
     * @param string $unvan
     */
    public function __construct($adSoyad = null, $birim = null, $kurulKomisyonGorevKod = null, $kurulKomisyonGorevValue = null, $kurulKomisyonTanimKod = null, $kurulKomisyonTanimValue = null, $kurulKomisyonTipKod = null, $kurulKomisyonTipValue = null, $unvan = null)
    {
        $this
            ->setAdSoyad($adSoyad)
            ->setBirim($birim)
            ->setKurulKomisyonGorevKod($kurulKomisyonGorevKod)
            ->setKurulKomisyonGorevValue($kurulKomisyonGorevValue)
            ->setKurulKomisyonTanimKod($kurulKomisyonTanimKod)
            ->setKurulKomisyonTanimValue($kurulKomisyonTanimValue)
            ->setKurulKomisyonTipKod($kurulKomisyonTipKod)
            ->setKurulKomisyonTipValue($kurulKomisyonTipValue)
            ->setUnvan($unvan);
    }

    /**
     * Get AdSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAdSoyad()
    {
        return isset($this->AdSoyad) ? $this->AdSoyad : null;
    }

    /**
     * Set AdSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $adSoyad
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setAdSoyad($adSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($adSoyad) && !is_string($adSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($adSoyad)), __LINE__);
        }
        if (is_null($adSoyad) || (is_array($adSoyad) && empty($adSoyad))) {
            unset($this->AdSoyad);
        } else {
            $this->AdSoyad = $adSoyad;
        }

        return $this;
    }

    /**
     * Get Birim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirim()
    {
        return isset($this->Birim) ? $this->Birim : null;
    }

    /**
     * Set Birim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birim
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setBirim($birim = null)
    {
        // validation for constraint: string
        if (!is_null($birim) && !is_string($birim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birim)), __LINE__);
        }
        if (is_null($birim) || (is_array($birim) && empty($birim))) {
            unset($this->Birim);
        } else {
            $this->Birim = $birim;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonGorevKod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonGorevKod()
    {
        return isset($this->KurulKomisyonGorevKod) ? $this->KurulKomisyonGorevKod : null;
    }

    /**
     * Set KurulKomisyonGorevKod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonGorevKod
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setKurulKomisyonGorevKod($kurulKomisyonGorevKod = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonGorevKod) && !is_string($kurulKomisyonGorevKod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonGorevKod)), __LINE__);
        }
        if (is_null($kurulKomisyonGorevKod) || (is_array($kurulKomisyonGorevKod) && empty($kurulKomisyonGorevKod))) {
            unset($this->KurulKomisyonGorevKod);
        } else {
            $this->KurulKomisyonGorevKod = $kurulKomisyonGorevKod;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonGorevValue value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonGorevValue()
    {
        return isset($this->KurulKomisyonGorevValue) ? $this->KurulKomisyonGorevValue : null;
    }

    /**
     * Set KurulKomisyonGorevValue value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonGorevValue
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setKurulKomisyonGorevValue($kurulKomisyonGorevValue = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonGorevValue) && !is_string($kurulKomisyonGorevValue)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonGorevValue)), __LINE__);
        }
        if (is_null($kurulKomisyonGorevValue) || (is_array($kurulKomisyonGorevValue) && empty($kurulKomisyonGorevValue))) {
            unset($this->KurulKomisyonGorevValue);
        } else {
            $this->KurulKomisyonGorevValue = $kurulKomisyonGorevValue;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonTanimKod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonTanimKod()
    {
        return isset($this->KurulKomisyonTanimKod) ? $this->KurulKomisyonTanimKod : null;
    }

    /**
     * Set KurulKomisyonTanimKod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonTanimKod
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setKurulKomisyonTanimKod($kurulKomisyonTanimKod = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonTanimKod) && !is_string($kurulKomisyonTanimKod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonTanimKod)), __LINE__);
        }
        if (is_null($kurulKomisyonTanimKod) || (is_array($kurulKomisyonTanimKod) && empty($kurulKomisyonTanimKod))) {
            unset($this->KurulKomisyonTanimKod);
        } else {
            $this->KurulKomisyonTanimKod = $kurulKomisyonTanimKod;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonTanimValue value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonTanimValue()
    {
        return isset($this->KurulKomisyonTanimValue) ? $this->KurulKomisyonTanimValue : null;
    }

    /**
     * Set KurulKomisyonTanimValue value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonTanimValue
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setKurulKomisyonTanimValue($kurulKomisyonTanimValue = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonTanimValue) && !is_string($kurulKomisyonTanimValue)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonTanimValue)), __LINE__);
        }
        if (is_null($kurulKomisyonTanimValue) || (is_array($kurulKomisyonTanimValue) && empty($kurulKomisyonTanimValue))) {
            unset($this->KurulKomisyonTanimValue);
        } else {
            $this->KurulKomisyonTanimValue = $kurulKomisyonTanimValue;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonTipKod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonTipKod()
    {
        return isset($this->KurulKomisyonTipKod) ? $this->KurulKomisyonTipKod : null;
    }

    /**
     * Set KurulKomisyonTipKod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonTipKod
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setKurulKomisyonTipKod($kurulKomisyonTipKod = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonTipKod) && !is_string($kurulKomisyonTipKod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonTipKod)), __LINE__);
        }
        if (is_null($kurulKomisyonTipKod) || (is_array($kurulKomisyonTipKod) && empty($kurulKomisyonTipKod))) {
            unset($this->KurulKomisyonTipKod);
        } else {
            $this->KurulKomisyonTipKod = $kurulKomisyonTipKod;
        }

        return $this;
    }

    /**
     * Get KurulKomisyonTipValue value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulKomisyonTipValue()
    {
        return isset($this->KurulKomisyonTipValue) ? $this->KurulKomisyonTipValue : null;
    }

    /**
     * Set KurulKomisyonTipValue value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulKomisyonTipValue
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setKurulKomisyonTipValue($kurulKomisyonTipValue = null)
    {
        // validation for constraint: string
        if (!is_null($kurulKomisyonTipValue) && !is_string($kurulKomisyonTipValue)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulKomisyonTipValue)), __LINE__);
        }
        if (is_null($kurulKomisyonTipValue) || (is_array($kurulKomisyonTipValue) && empty($kurulKomisyonTipValue))) {
            unset($this->KurulKomisyonTipValue);
        } else {
            $this->KurulKomisyonTipValue = $kurulKomisyonTipValue;
        }

        return $this;
    }

    /**
     * Get Unvan value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getUnvan()
    {
        return isset($this->Unvan) ? $this->Unvan : null;
    }

    /**
     * Set Unvan value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $unvan
     *
     * @return \StructType\KurulKomisyonDetayDVO
     */
    public function setUnvan($unvan = null)
    {
        // validation for constraint: string
        if (!is_null($unvan) && !is_string($unvan)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($unvan)), __LINE__);
        }
        if (is_null($unvan) || (is_array($unvan) && empty($unvan))) {
            unset($this->Unvan);
        } else {
            $this->Unvan = $unvan;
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
     * @return \StructType\KurulKomisyonDetayDVO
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
