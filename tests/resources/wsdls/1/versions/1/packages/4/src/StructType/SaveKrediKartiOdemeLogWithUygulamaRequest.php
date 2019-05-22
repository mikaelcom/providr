<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SaveKrediKartiOdemeLogWithUygulamaRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SaveKrediKartiOdemeLogWithUygulamaRequest.
 */
class SaveKrediKartiOdemeLogWithUygulamaRequest extends RequestBase
{
    /**
     * The IP
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $IP;
    /**
     * The KullaniciAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KullaniciAdi;
    /**
     * The Sifre
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Sifre;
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
     * The rezervasyonAktiviteID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $rezervasyonAktiviteID;
    /**
     * The rezervasyonUygulamaID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $rezervasyonUygulamaID;
    /**
     * The tcKimlikNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $tcKimlikNo;
    /**
     * The transactionID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $transactionID;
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
     * Constructor method for SaveKrediKartiOdemeLogWithUygulamaRequest.
     *
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setIP()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setKullaniciAdi()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setSifre()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setBaslangicTarihi()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setBitisTarihi()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setRezervasyonAktiviteID()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setRezervasyonUygulamaID()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setTcKimlikNo()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setTransactionID()
     * @uses SaveKrediKartiOdemeLogWithUygulamaRequest::setTutar()
     *
     * @param string $iP
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param string $baslangicTarihi
     * @param string $bitisTarihi
     * @param int    $rezervasyonAktiviteID
     * @param int    $rezervasyonUygulamaID
     * @param string $tcKimlikNo
     * @param string $transactionID
     * @param string $tutar
     */
    public function __construct($iP = null, $kullaniciAdi = null, $sifre = null, $baslangicTarihi = null, $bitisTarihi = null, $rezervasyonAktiviteID = null, $rezervasyonUygulamaID = null, $tcKimlikNo = null, $transactionID = null, $tutar = null)
    {
        $this
            ->setIP($iP)
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setBaslangicTarihi($baslangicTarihi)
            ->setBitisTarihi($bitisTarihi)
            ->setRezervasyonAktiviteID($rezervasyonAktiviteID)
            ->setRezervasyonUygulamaID($rezervasyonUygulamaID)
            ->setTcKimlikNo($tcKimlikNo)
            ->setTransactionID($transactionID)
            ->setTutar($tutar);
    }

    /**
     * Get IP value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getIP()
    {
        return isset($this->IP) ? $this->IP : null;
    }

    /**
     * Set IP value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $iP
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
     */
    public function setIP($iP = null)
    {
        // validation for constraint: string
        if (!is_null($iP) && !is_string($iP)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($iP)), __LINE__);
        }
        if (is_null($iP) || (is_array($iP) && empty($iP))) {
            unset($this->IP);
        } else {
            $this->IP = $iP;
        }

        return $this;
    }

    /**
     * Get KullaniciAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKullaniciAdi()
    {
        return isset($this->KullaniciAdi) ? $this->KullaniciAdi : null;
    }

    /**
     * Set KullaniciAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kullaniciAdi
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
     */
    public function setKullaniciAdi($kullaniciAdi = null)
    {
        // validation for constraint: string
        if (!is_null($kullaniciAdi) && !is_string($kullaniciAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kullaniciAdi)), __LINE__);
        }
        if (is_null($kullaniciAdi) || (is_array($kullaniciAdi) && empty($kullaniciAdi))) {
            unset($this->KullaniciAdi);
        } else {
            $this->KullaniciAdi = $kullaniciAdi;
        }

        return $this;
    }

    /**
     * Get Sifre value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSifre()
    {
        return isset($this->Sifre) ? $this->Sifre : null;
    }

    /**
     * Set Sifre value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $sifre
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
     */
    public function setSifre($sifre = null)
    {
        // validation for constraint: string
        if (!is_null($sifre) && !is_string($sifre)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sifre)), __LINE__);
        }
        if (is_null($sifre) || (is_array($sifre) && empty($sifre))) {
            unset($this->Sifre);
        } else {
            $this->Sifre = $sifre;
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
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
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
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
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
     * Get rezervasyonAktiviteID value.
     *
     * @return int|null
     */
    public function getRezervasyonAktiviteID()
    {
        return $this->rezervasyonAktiviteID;
    }

    /**
     * Set rezervasyonAktiviteID value.
     *
     * @param int $rezervasyonAktiviteID
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
     */
    public function setRezervasyonAktiviteID($rezervasyonAktiviteID = null)
    {
        // validation for constraint: int
        if (!is_null($rezervasyonAktiviteID) && !is_numeric($rezervasyonAktiviteID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($rezervasyonAktiviteID)), __LINE__);
        }
        $this->rezervasyonAktiviteID = $rezervasyonAktiviteID;

        return $this;
    }

    /**
     * Get rezervasyonUygulamaID value.
     *
     * @return int|null
     */
    public function getRezervasyonUygulamaID()
    {
        return $this->rezervasyonUygulamaID;
    }

    /**
     * Set rezervasyonUygulamaID value.
     *
     * @param int $rezervasyonUygulamaID
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
     */
    public function setRezervasyonUygulamaID($rezervasyonUygulamaID = null)
    {
        // validation for constraint: int
        if (!is_null($rezervasyonUygulamaID) && !is_numeric($rezervasyonUygulamaID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($rezervasyonUygulamaID)), __LINE__);
        }
        $this->rezervasyonUygulamaID = $rezervasyonUygulamaID;

        return $this;
    }

    /**
     * Get tcKimlikNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTcKimlikNo()
    {
        return isset($this->tcKimlikNo) ? $this->tcKimlikNo : null;
    }

    /**
     * Set tcKimlikNo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $tcKimlikNo
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
     */
    public function setTcKimlikNo($tcKimlikNo = null)
    {
        // validation for constraint: string
        if (!is_null($tcKimlikNo) && !is_string($tcKimlikNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($tcKimlikNo)), __LINE__);
        }
        if (is_null($tcKimlikNo) || (is_array($tcKimlikNo) && empty($tcKimlikNo))) {
            unset($this->tcKimlikNo);
        } else {
            $this->tcKimlikNo = $tcKimlikNo;
        }

        return $this;
    }

    /**
     * Get transactionID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTransactionID()
    {
        return isset($this->transactionID) ? $this->transactionID : null;
    }

    /**
     * Set transactionID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $transactionID
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
     */
    public function setTransactionID($transactionID = null)
    {
        // validation for constraint: string
        if (!is_null($transactionID) && !is_string($transactionID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($transactionID)), __LINE__);
        }
        if (is_null($transactionID) || (is_array($transactionID) && empty($transactionID))) {
            unset($this->transactionID);
        } else {
            $this->transactionID = $transactionID;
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
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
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
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaRequest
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
