<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BirimlerRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:BirimlerRequest.
 */
class BirimlerRequest extends RequestBase
{
    /**
     * The BirimTipID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimTipID;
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
     * The UstBirim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $UstBirim;

    /**
     * Constructor method for BirimlerRequest.
     *
     * @uses BirimlerRequest::setBirimTipID()
     * @uses BirimlerRequest::setKullaniciAdi()
     * @uses BirimlerRequest::setSifre()
     * @uses BirimlerRequest::setUstBirim()
     *
     * @param string $birimTipID
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param int    $ustBirim
     */
    public function __construct($birimTipID = null, $kullaniciAdi = null, $sifre = null, $ustBirim = null)
    {
        $this
            ->setBirimTipID($birimTipID)
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setUstBirim($ustBirim);
    }

    /**
     * Get BirimTipID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimTipID()
    {
        return isset($this->BirimTipID) ? $this->BirimTipID : null;
    }

    /**
     * Set BirimTipID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimTipID
     *
     * @return \StructType\BirimlerRequest
     */
    public function setBirimTipID($birimTipID = null)
    {
        // validation for constraint: string
        if (!is_null($birimTipID) && !is_string($birimTipID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimTipID)), __LINE__);
        }
        if (is_null($birimTipID) || (is_array($birimTipID) && empty($birimTipID))) {
            unset($this->BirimTipID);
        } else {
            $this->BirimTipID = $birimTipID;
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
     * @return \StructType\BirimlerRequest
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
     * @return \StructType\BirimlerRequest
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
     * Get UstBirim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getUstBirim()
    {
        return isset($this->UstBirim) ? $this->UstBirim : null;
    }

    /**
     * Set UstBirim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $ustBirim
     *
     * @return \StructType\BirimlerRequest
     */
    public function setUstBirim($ustBirim = null)
    {
        // validation for constraint: int
        if (!is_null($ustBirim) && !is_numeric($ustBirim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ustBirim)), __LINE__);
        }
        if (is_null($ustBirim) || (is_array($ustBirim) && empty($ustBirim))) {
            unset($this->UstBirim);
        } else {
            $this->UstBirim = $ustBirim;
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
     * @return \StructType\BirimlerRequest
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
