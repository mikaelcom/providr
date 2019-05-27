<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KonferansListesiResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KonferansListesiResponse.
 */
class KonferansListesiResponse extends AbstractStructBase
{
    /**
     * The ID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $ID;
    /**
     * The baslangicTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $baslangicTarihi;
    /**
     * The bitisTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $bitisTarihi;
    /**
     * The duzenleyen
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $duzenleyen;
    /**
     * The konu
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $konu;
    /**
     * The salonAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $salonAdi;
    /**
     * The salonID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $salonID;
    /**
     * The tutar
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var float
     */
    public $tutar;

    /**
     * Constructor method for KonferansListesiResponse.
     *
     * @uses KonferansListesiResponse::setID()
     * @uses KonferansListesiResponse::setBaslangicTarihi()
     * @uses KonferansListesiResponse::setBitisTarihi()
     * @uses KonferansListesiResponse::setDuzenleyen()
     * @uses KonferansListesiResponse::setKonu()
     * @uses KonferansListesiResponse::setSalonAdi()
     * @uses KonferansListesiResponse::setSalonID()
     * @uses KonferansListesiResponse::setTutar()
     *
     * @param int    $iD
     * @param string $baslangicTarihi
     * @param string $bitisTarihi
     * @param string $duzenleyen
     * @param string $konu
     * @param string $salonAdi
     * @param int    $salonID
     * @param float  $tutar
     */
    public function __construct($iD = null, $baslangicTarihi = null, $bitisTarihi = null, $duzenleyen = null, $konu = null, $salonAdi = null, $salonID = null, $tutar = null)
    {
        $this
            ->setID($iD)
            ->setBaslangicTarihi($baslangicTarihi)
            ->setBitisTarihi($bitisTarihi)
            ->setDuzenleyen($duzenleyen)
            ->setKonu($konu)
            ->setSalonAdi($salonAdi)
            ->setSalonID($salonID)
            ->setTutar($tutar);
    }

    /**
     * Get ID value.
     *
     * @return int|null
     */
    public function getID()
    {
        return $this->ID;
    }

    /**
     * Set ID value.
     *
     * @param int $iD
     *
     * @return \StructType\KonferansListesiResponse
     */
    public function setID($iD = null)
    {
        // validation for constraint: int
        if (!is_null($iD) && !is_numeric($iD)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($iD)), __LINE__);
        }
        $this->ID = $iD;

        return $this;
    }

    /**
     * Get baslangicTarihi value.
     *
     * @return string|null
     */
    public function getBaslangicTarihi()
    {
        return $this->baslangicTarihi;
    }

    /**
     * Set baslangicTarihi value.
     *
     * @param string $baslangicTarihi
     *
     * @return \StructType\KonferansListesiResponse
     */
    public function setBaslangicTarihi($baslangicTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($baslangicTarihi) && !is_string($baslangicTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($baslangicTarihi)), __LINE__);
        }
        $this->baslangicTarihi = $baslangicTarihi;

        return $this;
    }

    /**
     * Get bitisTarihi value.
     *
     * @return string|null
     */
    public function getBitisTarihi()
    {
        return $this->bitisTarihi;
    }

    /**
     * Set bitisTarihi value.
     *
     * @param string $bitisTarihi
     *
     * @return \StructType\KonferansListesiResponse
     */
    public function setBitisTarihi($bitisTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($bitisTarihi) && !is_string($bitisTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bitisTarihi)), __LINE__);
        }
        $this->bitisTarihi = $bitisTarihi;

        return $this;
    }

    /**
     * Get duzenleyen value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getDuzenleyen()
    {
        return isset($this->duzenleyen) ? $this->duzenleyen : null;
    }

    /**
     * Set duzenleyen value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $duzenleyen
     *
     * @return \StructType\KonferansListesiResponse
     */
    public function setDuzenleyen($duzenleyen = null)
    {
        // validation for constraint: string
        if (!is_null($duzenleyen) && !is_string($duzenleyen)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($duzenleyen)), __LINE__);
        }
        if (is_null($duzenleyen) || (is_array($duzenleyen) && empty($duzenleyen))) {
            unset($this->duzenleyen);
        } else {
            $this->duzenleyen = $duzenleyen;
        }

        return $this;
    }

    /**
     * Get konu value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKonu()
    {
        return isset($this->konu) ? $this->konu : null;
    }

    /**
     * Set konu value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $konu
     *
     * @return \StructType\KonferansListesiResponse
     */
    public function setKonu($konu = null)
    {
        // validation for constraint: string
        if (!is_null($konu) && !is_string($konu)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($konu)), __LINE__);
        }
        if (is_null($konu) || (is_array($konu) && empty($konu))) {
            unset($this->konu);
        } else {
            $this->konu = $konu;
        }

        return $this;
    }

    /**
     * Get salonAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSalonAdi()
    {
        return isset($this->salonAdi) ? $this->salonAdi : null;
    }

    /**
     * Set salonAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $salonAdi
     *
     * @return \StructType\KonferansListesiResponse
     */
    public function setSalonAdi($salonAdi = null)
    {
        // validation for constraint: string
        if (!is_null($salonAdi) && !is_string($salonAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($salonAdi)), __LINE__);
        }
        if (is_null($salonAdi) || (is_array($salonAdi) && empty($salonAdi))) {
            unset($this->salonAdi);
        } else {
            $this->salonAdi = $salonAdi;
        }

        return $this;
    }

    /**
     * Get salonID value.
     *
     * @return int|null
     */
    public function getSalonID()
    {
        return $this->salonID;
    }

    /**
     * Set salonID value.
     *
     * @param int $salonID
     *
     * @return \StructType\KonferansListesiResponse
     */
    public function setSalonID($salonID = null)
    {
        // validation for constraint: int
        if (!is_null($salonID) && !is_numeric($salonID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($salonID)), __LINE__);
        }
        $this->salonID = $salonID;

        return $this;
    }

    /**
     * Get tutar value.
     *
     * @return float|null
     */
    public function getTutar()
    {
        return $this->tutar;
    }

    /**
     * Set tutar value.
     *
     * @param float $tutar
     *
     * @return \StructType\KonferansListesiResponse
     */
    public function setTutar($tutar = null)
    {
        $this->tutar = $tutar;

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
     * @return \StructType\KonferansListesiResponse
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
