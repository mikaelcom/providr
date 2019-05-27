<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for UpdateKrediKartiOdemeLogResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:UpdateKrediKartiOdemeLogResponse.
 */
class UpdateKrediKartiOdemeLogResponse extends ResponseBase
{
    /**
     * The adSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $adSoyad;
    /**
     * The baslangicTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $baslangicTarihi;
    /**
     * The bitisTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $bitisTarihi;
    /**
     * The hataMesaji
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $hataMesaji;
    /**
     * The kayitBasarilimi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $kayitBasarilimi;
    /**
     * The rezervasyonAktiviteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $rezervasyonAktiviteID;
    /**
     * The rezervasyonUygulamaID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $rezervasyonUygulamaID;
    /**
     * The tcKimlik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $tcKimlik;
    /**
     * The toplamTutar
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $toplamTutar;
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
     * The UpdateKrediKartiOdemeLogResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public $UpdateKrediKartiOdemeLogResult;

    /**
     * Constructor method for UpdateKrediKartiOdemeLogResponse.
     *
     * @uses UpdateKrediKartiOdemeLogResponse::setAdSoyad()
     * @uses UpdateKrediKartiOdemeLogResponse::setBaslangicTarihi()
     * @uses UpdateKrediKartiOdemeLogResponse::setBitisTarihi()
     * @uses UpdateKrediKartiOdemeLogResponse::setHataMesaji()
     * @uses UpdateKrediKartiOdemeLogResponse::setKayitBasarilimi()
     * @uses UpdateKrediKartiOdemeLogResponse::setRezervasyonAktiviteID()
     * @uses UpdateKrediKartiOdemeLogResponse::setRezervasyonUygulamaID()
     * @uses UpdateKrediKartiOdemeLogResponse::setTcKimlik()
     * @uses UpdateKrediKartiOdemeLogResponse::setToplamTutar()
     * @uses UpdateKrediKartiOdemeLogResponse::setTutar()
     * @uses UpdateKrediKartiOdemeLogResponse::setUpdateKrediKartiOdemeLogResult()
     *
     * @param string                                       $adSoyad
     * @param string                                       $baslangicTarihi
     * @param string                                       $bitisTarihi
     * @param string                                       $hataMesaji
     * @param bool                                         $kayitBasarilimi
     * @param string                                       $rezervasyonAktiviteID
     * @param string                                       $rezervasyonUygulamaID
     * @param string                                       $tcKimlik
     * @param string                                       $toplamTutar
     * @param string                                       $tutar
     * @param \StructType\UpdateKrediKartiOdemeLogResponse $updateKrediKartiOdemeLogResult
     */
    public function __construct($adSoyad = null, $baslangicTarihi = null, $bitisTarihi = null, $hataMesaji = null, $kayitBasarilimi = null, $rezervasyonAktiviteID = null, $rezervasyonUygulamaID = null, $tcKimlik = null, $toplamTutar = null, $tutar = null, \StructType\UpdateKrediKartiOdemeLogResponse $updateKrediKartiOdemeLogResult = null)
    {
        $this
            ->setAdSoyad($adSoyad)
            ->setBaslangicTarihi($baslangicTarihi)
            ->setBitisTarihi($bitisTarihi)
            ->setHataMesaji($hataMesaji)
            ->setKayitBasarilimi($kayitBasarilimi)
            ->setRezervasyonAktiviteID($rezervasyonAktiviteID)
            ->setRezervasyonUygulamaID($rezervasyonUygulamaID)
            ->setTcKimlik($tcKimlik)
            ->setToplamTutar($toplamTutar)
            ->setTutar($tutar)
            ->setUpdateKrediKartiOdemeLogResult($updateKrediKartiOdemeLogResult);
    }

    /**
     * Get adSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAdSoyad()
    {
        return isset($this->adSoyad) ? $this->adSoyad : null;
    }

    /**
     * Set adSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $adSoyad
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setAdSoyad($adSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($adSoyad) && !is_string($adSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($adSoyad)), __LINE__);
        }
        if (is_null($adSoyad) || (is_array($adSoyad) && empty($adSoyad))) {
            unset($this->adSoyad);
        } else {
            $this->adSoyad = $adSoyad;
        }

        return $this;
    }

    /**
     * Get baslangicTarihi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBaslangicTarihi()
    {
        return isset($this->baslangicTarihi) ? $this->baslangicTarihi : null;
    }

    /**
     * Set baslangicTarihi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $baslangicTarihi
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setBaslangicTarihi($baslangicTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($baslangicTarihi) && !is_string($baslangicTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($baslangicTarihi)), __LINE__);
        }
        if (is_null($baslangicTarihi) || (is_array($baslangicTarihi) && empty($baslangicTarihi))) {
            unset($this->baslangicTarihi);
        } else {
            $this->baslangicTarihi = $baslangicTarihi;
        }

        return $this;
    }

    /**
     * Get bitisTarihi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBitisTarihi()
    {
        return isset($this->bitisTarihi) ? $this->bitisTarihi : null;
    }

    /**
     * Set bitisTarihi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $bitisTarihi
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setBitisTarihi($bitisTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($bitisTarihi) && !is_string($bitisTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bitisTarihi)), __LINE__);
        }
        if (is_null($bitisTarihi) || (is_array($bitisTarihi) && empty($bitisTarihi))) {
            unset($this->bitisTarihi);
        } else {
            $this->bitisTarihi = $bitisTarihi;
        }

        return $this;
    }

    /**
     * Get hataMesaji value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getHataMesaji()
    {
        return isset($this->hataMesaji) ? $this->hataMesaji : null;
    }

    /**
     * Set hataMesaji value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $hataMesaji
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setHataMesaji($hataMesaji = null)
    {
        // validation for constraint: string
        if (!is_null($hataMesaji) && !is_string($hataMesaji)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($hataMesaji)), __LINE__);
        }
        if (is_null($hataMesaji) || (is_array($hataMesaji) && empty($hataMesaji))) {
            unset($this->hataMesaji);
        } else {
            $this->hataMesaji = $hataMesaji;
        }

        return $this;
    }

    /**
     * Get kayitBasarilimi value.
     *
     * @return bool|null
     */
    public function getKayitBasarilimi()
    {
        return $this->kayitBasarilimi;
    }

    /**
     * Set kayitBasarilimi value.
     *
     * @param bool $kayitBasarilimi
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setKayitBasarilimi($kayitBasarilimi = null)
    {
        $this->kayitBasarilimi = $kayitBasarilimi;

        return $this;
    }

    /**
     * Get rezervasyonAktiviteID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getRezervasyonAktiviteID()
    {
        return isset($this->rezervasyonAktiviteID) ? $this->rezervasyonAktiviteID : null;
    }

    /**
     * Set rezervasyonAktiviteID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $rezervasyonAktiviteID
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setRezervasyonAktiviteID($rezervasyonAktiviteID = null)
    {
        // validation for constraint: string
        if (!is_null($rezervasyonAktiviteID) && !is_string($rezervasyonAktiviteID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($rezervasyonAktiviteID)), __LINE__);
        }
        if (is_null($rezervasyonAktiviteID) || (is_array($rezervasyonAktiviteID) && empty($rezervasyonAktiviteID))) {
            unset($this->rezervasyonAktiviteID);
        } else {
            $this->rezervasyonAktiviteID = $rezervasyonAktiviteID;
        }

        return $this;
    }

    /**
     * Get rezervasyonUygulamaID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getRezervasyonUygulamaID()
    {
        return isset($this->rezervasyonUygulamaID) ? $this->rezervasyonUygulamaID : null;
    }

    /**
     * Set rezervasyonUygulamaID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $rezervasyonUygulamaID
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setRezervasyonUygulamaID($rezervasyonUygulamaID = null)
    {
        // validation for constraint: string
        if (!is_null($rezervasyonUygulamaID) && !is_string($rezervasyonUygulamaID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($rezervasyonUygulamaID)), __LINE__);
        }
        if (is_null($rezervasyonUygulamaID) || (is_array($rezervasyonUygulamaID) && empty($rezervasyonUygulamaID))) {
            unset($this->rezervasyonUygulamaID);
        } else {
            $this->rezervasyonUygulamaID = $rezervasyonUygulamaID;
        }

        return $this;
    }

    /**
     * Get tcKimlik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTcKimlik()
    {
        return isset($this->tcKimlik) ? $this->tcKimlik : null;
    }

    /**
     * Set tcKimlik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tcKimlik
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setTcKimlik($tcKimlik = null)
    {
        // validation for constraint: string
        if (!is_null($tcKimlik) && !is_string($tcKimlik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tcKimlik)), __LINE__);
        }
        if (is_null($tcKimlik) || (is_array($tcKimlik) && empty($tcKimlik))) {
            unset($this->tcKimlik);
        } else {
            $this->tcKimlik = $tcKimlik;
        }

        return $this;
    }

    /**
     * Get toplamTutar value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getToplamTutar()
    {
        return isset($this->toplamTutar) ? $this->toplamTutar : null;
    }

    /**
     * Set toplamTutar value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $toplamTutar
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setToplamTutar($toplamTutar = null)
    {
        // validation for constraint: string
        if (!is_null($toplamTutar) && !is_string($toplamTutar)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($toplamTutar)), __LINE__);
        }
        if (is_null($toplamTutar) || (is_array($toplamTutar) && empty($toplamTutar))) {
            unset($this->toplamTutar);
        } else {
            $this->toplamTutar = $toplamTutar;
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
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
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
     * Get UpdateKrediKartiOdemeLogResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse|null
     */
    public function getUpdateKrediKartiOdemeLogResult()
    {
        return isset($this->UpdateKrediKartiOdemeLogResult) ? $this->UpdateKrediKartiOdemeLogResult : null;
    }

    /**
     * Set UpdateKrediKartiOdemeLogResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\UpdateKrediKartiOdemeLogResponse $updateKrediKartiOdemeLogResult
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
     */
    public function setUpdateKrediKartiOdemeLogResult(\StructType\UpdateKrediKartiOdemeLogResponse $updateKrediKartiOdemeLogResult = null)
    {
        if (is_null($updateKrediKartiOdemeLogResult) || (is_array($updateKrediKartiOdemeLogResult) && empty($updateKrediKartiOdemeLogResult))) {
            unset($this->UpdateKrediKartiOdemeLogResult);
        } else {
            $this->UpdateKrediKartiOdemeLogResult = $updateKrediKartiOdemeLogResult;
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
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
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
