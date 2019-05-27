<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for HaliSahaRezervasyonListesiResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:HaliSahaRezervasyonListesiResponse.
 */
class HaliSahaRezervasyonListesiResponse extends AbstractStructBase
{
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
     * The haliSahaBaslik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $haliSahaBaslik;
    /**
     * The haliSahaID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $haliSahaID;
    /**
     * The kapaliMi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $kapaliMi;
    /**
     * The mekanBaslik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $mekanBaslik;
    /**
     * The mekanID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $mekanID;
    /**
     * The rezervasyonMu
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $rezervasyonMu;

    /**
     * Constructor method for HaliSahaRezervasyonListesiResponse.
     *
     * @uses HaliSahaRezervasyonListesiResponse::setBaslangicTarihi()
     * @uses HaliSahaRezervasyonListesiResponse::setBitisTarihi()
     * @uses HaliSahaRezervasyonListesiResponse::setHaliSahaBaslik()
     * @uses HaliSahaRezervasyonListesiResponse::setHaliSahaID()
     * @uses HaliSahaRezervasyonListesiResponse::setKapaliMi()
     * @uses HaliSahaRezervasyonListesiResponse::setMekanBaslik()
     * @uses HaliSahaRezervasyonListesiResponse::setMekanID()
     * @uses HaliSahaRezervasyonListesiResponse::setRezervasyonMu()
     *
     * @param string $baslangicTarihi
     * @param string $bitisTarihi
     * @param string $haliSahaBaslik
     * @param int    $haliSahaID
     * @param bool   $kapaliMi
     * @param string $mekanBaslik
     * @param int    $mekanID
     * @param bool   $rezervasyonMu
     */
    public function __construct($baslangicTarihi = null, $bitisTarihi = null, $haliSahaBaslik = null, $haliSahaID = null, $kapaliMi = null, $mekanBaslik = null, $mekanID = null, $rezervasyonMu = null)
    {
        $this
            ->setBaslangicTarihi($baslangicTarihi)
            ->setBitisTarihi($bitisTarihi)
            ->setHaliSahaBaslik($haliSahaBaslik)
            ->setHaliSahaID($haliSahaID)
            ->setKapaliMi($kapaliMi)
            ->setMekanBaslik($mekanBaslik)
            ->setMekanID($mekanID)
            ->setRezervasyonMu($rezervasyonMu);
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
     * @return \StructType\HaliSahaRezervasyonListesiResponse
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
     * @return \StructType\HaliSahaRezervasyonListesiResponse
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
     * Get haliSahaBaslik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getHaliSahaBaslik()
    {
        return isset($this->haliSahaBaslik) ? $this->haliSahaBaslik : null;
    }

    /**
     * Set haliSahaBaslik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $haliSahaBaslik
     *
     * @return \StructType\HaliSahaRezervasyonListesiResponse
     */
    public function setHaliSahaBaslik($haliSahaBaslik = null)
    {
        // validation for constraint: string
        if (!is_null($haliSahaBaslik) && !is_string($haliSahaBaslik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($haliSahaBaslik)), __LINE__);
        }
        if (is_null($haliSahaBaslik) || (is_array($haliSahaBaslik) && empty($haliSahaBaslik))) {
            unset($this->haliSahaBaslik);
        } else {
            $this->haliSahaBaslik = $haliSahaBaslik;
        }

        return $this;
    }

    /**
     * Get haliSahaID value.
     *
     * @return int|null
     */
    public function getHaliSahaID()
    {
        return $this->haliSahaID;
    }

    /**
     * Set haliSahaID value.
     *
     * @param int $haliSahaID
     *
     * @return \StructType\HaliSahaRezervasyonListesiResponse
     */
    public function setHaliSahaID($haliSahaID = null)
    {
        // validation for constraint: int
        if (!is_null($haliSahaID) && !is_numeric($haliSahaID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($haliSahaID)), __LINE__);
        }
        $this->haliSahaID = $haliSahaID;

        return $this;
    }

    /**
     * Get kapaliMi value.
     *
     * @return bool|null
     */
    public function getKapaliMi()
    {
        return $this->kapaliMi;
    }

    /**
     * Set kapaliMi value.
     *
     * @param bool $kapaliMi
     *
     * @return \StructType\HaliSahaRezervasyonListesiResponse
     */
    public function setKapaliMi($kapaliMi = null)
    {
        $this->kapaliMi = $kapaliMi;

        return $this;
    }

    /**
     * Get mekanBaslik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMekanBaslik()
    {
        return isset($this->mekanBaslik) ? $this->mekanBaslik : null;
    }

    /**
     * Set mekanBaslik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $mekanBaslik
     *
     * @return \StructType\HaliSahaRezervasyonListesiResponse
     */
    public function setMekanBaslik($mekanBaslik = null)
    {
        // validation for constraint: string
        if (!is_null($mekanBaslik) && !is_string($mekanBaslik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($mekanBaslik)), __LINE__);
        }
        if (is_null($mekanBaslik) || (is_array($mekanBaslik) && empty($mekanBaslik))) {
            unset($this->mekanBaslik);
        } else {
            $this->mekanBaslik = $mekanBaslik;
        }

        return $this;
    }

    /**
     * Get mekanID value.
     *
     * @return int|null
     */
    public function getMekanID()
    {
        return $this->mekanID;
    }

    /**
     * Set mekanID value.
     *
     * @param int $mekanID
     *
     * @return \StructType\HaliSahaRezervasyonListesiResponse
     */
    public function setMekanID($mekanID = null)
    {
        // validation for constraint: int
        if (!is_null($mekanID) && !is_numeric($mekanID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($mekanID)), __LINE__);
        }
        $this->mekanID = $mekanID;

        return $this;
    }

    /**
     * Get rezervasyonMu value.
     *
     * @return bool|null
     */
    public function getRezervasyonMu()
    {
        return $this->rezervasyonMu;
    }

    /**
     * Set rezervasyonMu value.
     *
     * @param bool $rezervasyonMu
     *
     * @return \StructType\HaliSahaRezervasyonListesiResponse
     */
    public function setRezervasyonMu($rezervasyonMu = null)
    {
        $this->rezervasyonMu = $rezervasyonMu;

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
     * @return \StructType\HaliSahaRezervasyonListesiResponse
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
