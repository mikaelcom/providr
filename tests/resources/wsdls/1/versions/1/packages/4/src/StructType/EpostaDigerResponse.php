<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for EpostaDigerResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:EpostaDigerResponse.
 */
class EpostaDigerResponse extends RequestBase
{
    /**
     * The Eposta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Eposta;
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
     * The adi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $adi;
    /**
     * The alive
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $alive;
    /**
     * The eklenmeTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var string
     */
    public $eklenmeTarihi;
    /**
     * The sifre
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $sifre;
    /**
     * The soyadi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $soyadi;
    /**
     * The status
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $status;

    /**
     * Constructor method for EpostaDigerResponse.
     *
     * @uses EpostaDigerResponse::setEposta()
     * @uses EpostaDigerResponse::setKullaniciAdi()
     * @uses EpostaDigerResponse::setSifre()
     * @uses EpostaDigerResponse::setAdi()
     * @uses EpostaDigerResponse::setAlive()
     * @uses EpostaDigerResponse::setEklenmeTarihi()
     * @uses EpostaDigerResponse::setSifre_1()
     * @uses EpostaDigerResponse::setSoyadi()
     * @uses EpostaDigerResponse::setStatus()
     *
     * @param string $eposta
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param string $adi
     * @param bool   $alive
     * @param string $eklenmeTarihi
     * @param string $sifre
     * @param string $soyadi
     * @param bool   $status
     */
    public function __construct($eposta = null, $kullaniciAdi = null, $sifre = null, $adi = null, $alive = null, $eklenmeTarihi = null, $sifre = null, $soyadi = null, $status = null)
    {
        $this
            ->setEposta($eposta)
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setAdi($adi)
            ->setAlive($alive)
            ->setEklenmeTarihi($eklenmeTarihi)
            ->setSifre_1($sifre)
            ->setSoyadi($soyadi)
            ->setStatus($status);
    }

    /**
     * Get Eposta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEposta()
    {
        return isset($this->Eposta) ? $this->Eposta : null;
    }

    /**
     * Set Eposta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eposta
     *
     * @return \StructType\EpostaDigerResponse
     */
    public function setEposta($eposta = null)
    {
        // validation for constraint: string
        if (!is_null($eposta) && !is_string($eposta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eposta)), __LINE__);
        }
        if (is_null($eposta) || (is_array($eposta) && empty($eposta))) {
            unset($this->Eposta);
        } else {
            $this->Eposta = $eposta;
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
     * @return \StructType\EpostaDigerResponse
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
     * @return \StructType\EpostaDigerResponse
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
     * Get adi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAdi()
    {
        return isset($this->adi) ? $this->adi : null;
    }

    /**
     * Set adi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $adi
     *
     * @return \StructType\EpostaDigerResponse
     */
    public function setAdi($adi = null)
    {
        // validation for constraint: string
        if (!is_null($adi) && !is_string($adi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($adi)), __LINE__);
        }
        if (is_null($adi) || (is_array($adi) && empty($adi))) {
            unset($this->adi);
        } else {
            $this->adi = $adi;
        }

        return $this;
    }

    /**
     * Get alive value.
     *
     * @return bool|null
     */
    public function getAlive()
    {
        return $this->alive;
    }

    /**
     * Set alive value.
     *
     * @param bool $alive
     *
     * @return \StructType\EpostaDigerResponse
     */
    public function setAlive($alive = null)
    {
        $this->alive = $alive;

        return $this;
    }

    /**
     * Get eklenmeTarihi value.
     *
     * @return string|null
     */
    public function getEklenmeTarihi()
    {
        return $this->eklenmeTarihi;
    }

    /**
     * Set eklenmeTarihi value.
     *
     * @param string $eklenmeTarihi
     *
     * @return \StructType\EpostaDigerResponse
     */
    public function setEklenmeTarihi($eklenmeTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($eklenmeTarihi) && !is_string($eklenmeTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eklenmeTarihi)), __LINE__);
        }
        $this->eklenmeTarihi = $eklenmeTarihi;

        return $this;
    }

    /**
     * Get sifre_1 value.
     *
     * @return sifre_1
     */
    public function getSifre_1()
    {
        return isset($this->sifre) ? $this->sifre : null;
    }

    /**
     * Set Sifre value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $sifre
     *
     * @return \StructType\EpostaDigerResponse
     */
    public function setSifre_1($sifre = null)
    {
        // validation for constraint: string
        if (!is_null($sifre) && !is_string($sifre)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sifre)), __LINE__);
        }
        if (is_null($sifre) || (is_array($sifre) && empty($sifre))) {
            unset($this->sifre);
        } else {
            $this->sifre = $sifre;
        }

        return $this;
    }

    /**
     * Get soyadi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSoyadi()
    {
        return isset($this->soyadi) ? $this->soyadi : null;
    }

    /**
     * Set soyadi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $soyadi
     *
     * @return \StructType\EpostaDigerResponse
     */
    public function setSoyadi($soyadi = null)
    {
        // validation for constraint: string
        if (!is_null($soyadi) && !is_string($soyadi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($soyadi)), __LINE__);
        }
        if (is_null($soyadi) || (is_array($soyadi) && empty($soyadi))) {
            unset($this->soyadi);
        } else {
            $this->soyadi = $soyadi;
        }

        return $this;
    }

    /**
     * Get status value.
     *
     * @return bool|null
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set status value.
     *
     * @param bool $status
     *
     * @return \StructType\EpostaDigerResponse
     */
    public function setStatus($status = null)
    {
        $this->status = $status;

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
     * @return \StructType\EpostaDigerResponse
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
