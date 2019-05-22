<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for TenisKortuRezervasyonDetayResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:TenisKortuRezervasyonDetayResponse.
 */
class TenisKortuRezervasyonDetayResponse extends AbstractStructBase
{
    /**
     * The baslangicSaati
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $baslangicSaati;
    /**
     * The bitisSaati
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $bitisSaati;
    /**
     * The kayitBulundu
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $kayitBulundu;
    /**
     * The kiralayanAdSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $kiralayanAdSoyad;
    /**
     * The tenisKortuBaslik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $tenisKortuBaslik;
    /**
     * The tutar
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $tutar;

    /**
     * Constructor method for TenisKortuRezervasyonDetayResponse.
     *
     * @uses TenisKortuRezervasyonDetayResponse::setBaslangicSaati()
     * @uses TenisKortuRezervasyonDetayResponse::setBitisSaati()
     * @uses TenisKortuRezervasyonDetayResponse::setKayitBulundu()
     * @uses TenisKortuRezervasyonDetayResponse::setKiralayanAdSoyad()
     * @uses TenisKortuRezervasyonDetayResponse::setTenisKortuBaslik()
     * @uses TenisKortuRezervasyonDetayResponse::setTutar()
     *
     * @param string $baslangicSaati
     * @param string $bitisSaati
     * @param bool   $kayitBulundu
     * @param string $kiralayanAdSoyad
     * @param string $tenisKortuBaslik
     * @param string $tutar
     */
    public function __construct($baslangicSaati = null, $bitisSaati = null, $kayitBulundu = null, $kiralayanAdSoyad = null, $tenisKortuBaslik = null, $tutar = null)
    {
        $this
            ->setBaslangicSaati($baslangicSaati)
            ->setBitisSaati($bitisSaati)
            ->setKayitBulundu($kayitBulundu)
            ->setKiralayanAdSoyad($kiralayanAdSoyad)
            ->setTenisKortuBaslik($tenisKortuBaslik)
            ->setTutar($tutar);
    }

    /**
     * Get baslangicSaati value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBaslangicSaati()
    {
        return isset($this->baslangicSaati) ? $this->baslangicSaati : null;
    }

    /**
     * Set baslangicSaati value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $baslangicSaati
     *
     * @return \StructType\TenisKortuRezervasyonDetayResponse
     */
    public function setBaslangicSaati($baslangicSaati = null)
    {
        // validation for constraint: string
        if (!is_null($baslangicSaati) && !is_string($baslangicSaati)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($baslangicSaati)), __LINE__);
        }
        if (is_null($baslangicSaati) || (is_array($baslangicSaati) && empty($baslangicSaati))) {
            unset($this->baslangicSaati);
        } else {
            $this->baslangicSaati = $baslangicSaati;
        }

        return $this;
    }

    /**
     * Get bitisSaati value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBitisSaati()
    {
        return isset($this->bitisSaati) ? $this->bitisSaati : null;
    }

    /**
     * Set bitisSaati value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $bitisSaati
     *
     * @return \StructType\TenisKortuRezervasyonDetayResponse
     */
    public function setBitisSaati($bitisSaati = null)
    {
        // validation for constraint: string
        if (!is_null($bitisSaati) && !is_string($bitisSaati)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bitisSaati)), __LINE__);
        }
        if (is_null($bitisSaati) || (is_array($bitisSaati) && empty($bitisSaati))) {
            unset($this->bitisSaati);
        } else {
            $this->bitisSaati = $bitisSaati;
        }

        return $this;
    }

    /**
     * Get kayitBulundu value.
     *
     * @return bool|null
     */
    public function getKayitBulundu()
    {
        return $this->kayitBulundu;
    }

    /**
     * Set kayitBulundu value.
     *
     * @param bool $kayitBulundu
     *
     * @return \StructType\TenisKortuRezervasyonDetayResponse
     */
    public function setKayitBulundu($kayitBulundu = null)
    {
        $this->kayitBulundu = $kayitBulundu;

        return $this;
    }

    /**
     * Get kiralayanAdSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKiralayanAdSoyad()
    {
        return isset($this->kiralayanAdSoyad) ? $this->kiralayanAdSoyad : null;
    }

    /**
     * Set kiralayanAdSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kiralayanAdSoyad
     *
     * @return \StructType\TenisKortuRezervasyonDetayResponse
     */
    public function setKiralayanAdSoyad($kiralayanAdSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($kiralayanAdSoyad) && !is_string($kiralayanAdSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kiralayanAdSoyad)), __LINE__);
        }
        if (is_null($kiralayanAdSoyad) || (is_array($kiralayanAdSoyad) && empty($kiralayanAdSoyad))) {
            unset($this->kiralayanAdSoyad);
        } else {
            $this->kiralayanAdSoyad = $kiralayanAdSoyad;
        }

        return $this;
    }

    /**
     * Get tenisKortuBaslik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTenisKortuBaslik()
    {
        return isset($this->tenisKortuBaslik) ? $this->tenisKortuBaslik : null;
    }

    /**
     * Set tenisKortuBaslik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tenisKortuBaslik
     *
     * @return \StructType\TenisKortuRezervasyonDetayResponse
     */
    public function setTenisKortuBaslik($tenisKortuBaslik = null)
    {
        // validation for constraint: string
        if (!is_null($tenisKortuBaslik) && !is_string($tenisKortuBaslik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tenisKortuBaslik)), __LINE__);
        }
        if (is_null($tenisKortuBaslik) || (is_array($tenisKortuBaslik) && empty($tenisKortuBaslik))) {
            unset($this->tenisKortuBaslik);
        } else {
            $this->tenisKortuBaslik = $tenisKortuBaslik;
        }

        return $this;
    }

    /**
     * Get tutar value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTutar()
    {
        return isset($this->tutar) ? $this->tutar : null;
    }

    /**
     * Set tutar value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tutar
     *
     * @return \StructType\TenisKortuRezervasyonDetayResponse
     */
    public function setTutar($tutar = null)
    {
        // validation for constraint: string
        if (!is_null($tutar) && !is_string($tutar)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tutar)), __LINE__);
        }
        if (is_null($tutar) || (is_array($tutar) && empty($tutar))) {
            unset($this->tutar);
        } else {
            $this->tutar = $tutar;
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
     * @return \StructType\TenisKortuRezervasyonDetayResponse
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
