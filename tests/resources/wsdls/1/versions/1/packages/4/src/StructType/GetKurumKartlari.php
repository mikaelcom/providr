<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GetKurumKartlari StructType.
 */
class GetKurumKartlari extends AbstractStructBase
{
    /**
     * The kullaniciAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $kullaniciAdi;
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
     * The kartNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $kartNo;

    /**
     * Constructor method for GetKurumKartlari.
     *
     * @uses GetKurumKartlari::setKullaniciAdi()
     * @uses GetKurumKartlari::setSifre()
     * @uses GetKurumKartlari::setKartNo()
     *
     * @param string $kullaniciAdi
     * @param string $sifre
     * @param string $kartNo
     */
    public function __construct($kullaniciAdi = null, $sifre = null, $kartNo = null)
    {
        $this
            ->setKullaniciAdi($kullaniciAdi)
            ->setSifre($sifre)
            ->setKartNo($kartNo);
    }

    /**
     * Get kullaniciAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKullaniciAdi()
    {
        return isset($this->kullaniciAdi) ? $this->kullaniciAdi : null;
    }

    /**
     * Set kullaniciAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kullaniciAdi
     *
     * @return \StructType\GetKurumKartlari
     */
    public function setKullaniciAdi($kullaniciAdi = null)
    {
        // validation for constraint: string
        if (!is_null($kullaniciAdi) && !is_string($kullaniciAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kullaniciAdi)), __LINE__);
        }
        if (is_null($kullaniciAdi) || (is_array($kullaniciAdi) && empty($kullaniciAdi))) {
            unset($this->kullaniciAdi);
        } else {
            $this->kullaniciAdi = $kullaniciAdi;
        }

        return $this;
    }

    /**
     * Get sifre value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSifre()
    {
        return isset($this->sifre) ? $this->sifre : null;
    }

    /**
     * Set sifre value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $sifre
     *
     * @return \StructType\GetKurumKartlari
     */
    public function setSifre($sifre = null)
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
     * Get kartNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKartNo()
    {
        return isset($this->kartNo) ? $this->kartNo : null;
    }

    /**
     * Set kartNo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kartNo
     *
     * @return \StructType\GetKurumKartlari
     */
    public function setKartNo($kartNo = null)
    {
        // validation for constraint: string
        if (!is_null($kartNo) && !is_string($kartNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kartNo)), __LINE__);
        }
        if (is_null($kartNo) || (is_array($kartNo) && empty($kartNo))) {
            unset($this->kartNo);
        } else {
            $this->kartNo = $kartNo;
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
     * @return \StructType\GetKurumKartlari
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
