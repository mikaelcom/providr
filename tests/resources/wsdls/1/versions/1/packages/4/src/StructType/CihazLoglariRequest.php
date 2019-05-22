<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CihazLoglariRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:CihazLoglariRequest.
 */
class CihazLoglariRequest extends RequestBase
{
    /**
     * The IpMacAdres
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $IpMacAdres;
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
     * The Loglar
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfCihazLog
     */
    public $Loglar;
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
     * Constructor method for CihazLoglariRequest.
     *
     * @uses CihazLoglariRequest::setIpMacAdres()
     * @uses CihazLoglariRequest::setKullaniciAdi()
     * @uses CihazLoglariRequest::setLoglar()
     * @uses CihazLoglariRequest::setSifre()
     *
     * @param string                     $ipMacAdres
     * @param string                     $kullaniciAdi
     * @param \ArrayType\ArrayOfCihazLog $loglar
     * @param string                     $sifre
     */
    public function __construct($ipMacAdres = null, $kullaniciAdi = null, \ArrayType\ArrayOfCihazLog $loglar = null, $sifre = null)
    {
        $this
            ->setIpMacAdres($ipMacAdres)
            ->setKullaniciAdi($kullaniciAdi)
            ->setLoglar($loglar)
            ->setSifre($sifre);
    }

    /**
     * Get IpMacAdres value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getIpMacAdres()
    {
        return isset($this->IpMacAdres) ? $this->IpMacAdres : null;
    }

    /**
     * Set IpMacAdres value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ipMacAdres
     *
     * @return \StructType\CihazLoglariRequest
     */
    public function setIpMacAdres($ipMacAdres = null)
    {
        // validation for constraint: string
        if (!is_null($ipMacAdres) && !is_string($ipMacAdres)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ipMacAdres)), __LINE__);
        }
        if (is_null($ipMacAdres) || (is_array($ipMacAdres) && empty($ipMacAdres))) {
            unset($this->IpMacAdres);
        } else {
            $this->IpMacAdres = $ipMacAdres;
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
     * @return \StructType\CihazLoglariRequest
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
     * Get Loglar value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfCihazLog|null
     */
    public function getLoglar()
    {
        return isset($this->Loglar) ? $this->Loglar : null;
    }

    /**
     * Set Loglar value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \ArrayType\ArrayOfCihazLog $loglar
     *
     * @return \StructType\CihazLoglariRequest
     */
    public function setLoglar(\ArrayType\ArrayOfCihazLog $loglar = null)
    {
        if (is_null($loglar) || (is_array($loglar) && empty($loglar))) {
            unset($this->Loglar);
        } else {
            $this->Loglar = $loglar;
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
     * @return \StructType\CihazLoglariRequest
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\CihazLoglariRequest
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
