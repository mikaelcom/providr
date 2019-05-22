<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for KullaniciKartlariResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:KullaniciKartlariResponse.
 */
class KullaniciKartlariResponse extends AbstractStructBase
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
     * The adSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $adSoyad;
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
     * The ogrenciId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $ogrenciId;
    /**
     * The personelId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $personelId;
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
     * Constructor method for KullaniciKartlariResponse.
     *
     * @uses KullaniciKartlariResponse::setID()
     * @uses KullaniciKartlariResponse::setAdSoyad()
     * @uses KullaniciKartlariResponse::setKartNo()
     * @uses KullaniciKartlariResponse::setOgrenciId()
     * @uses KullaniciKartlariResponse::setPersonelId()
     * @uses KullaniciKartlariResponse::setTcKimlikNo()
     *
     * @param int    $iD
     * @param string $adSoyad
     * @param string $kartNo
     * @param int    $ogrenciId
     * @param int    $personelId
     * @param string $tcKimlikNo
     */
    public function __construct($iD = null, $adSoyad = null, $kartNo = null, $ogrenciId = null, $personelId = null, $tcKimlikNo = null)
    {
        $this
            ->setID($iD)
            ->setAdSoyad($adSoyad)
            ->setKartNo($kartNo)
            ->setOgrenciId($ogrenciId)
            ->setPersonelId($personelId)
            ->setTcKimlikNo($tcKimlikNo);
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
     * @return \StructType\KullaniciKartlariResponse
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
     * @return \StructType\KullaniciKartlariResponse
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
     * @return \StructType\KullaniciKartlariResponse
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
     * Get ogrenciId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getOgrenciId()
    {
        return isset($this->ogrenciId) ? $this->ogrenciId : null;
    }

    /**
     * Set ogrenciId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $ogrenciId
     *
     * @return \StructType\KullaniciKartlariResponse
     */
    public function setOgrenciId($ogrenciId = null)
    {
        // validation for constraint: int
        if (!is_null($ogrenciId) && !is_numeric($ogrenciId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ogrenciId)), __LINE__);
        }
        if (is_null($ogrenciId) || (is_array($ogrenciId) && empty($ogrenciId))) {
            unset($this->ogrenciId);
        } else {
            $this->ogrenciId = $ogrenciId;
        }

        return $this;
    }

    /**
     * Get personelId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getPersonelId()
    {
        return isset($this->personelId) ? $this->personelId : null;
    }

    /**
     * Set personelId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $personelId
     *
     * @return \StructType\KullaniciKartlariResponse
     */
    public function setPersonelId($personelId = null)
    {
        // validation for constraint: int
        if (!is_null($personelId) && !is_numeric($personelId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($personelId)), __LINE__);
        }
        if (is_null($personelId) || (is_array($personelId) && empty($personelId))) {
            unset($this->personelId);
        } else {
            $this->personelId = $personelId;
        }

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
     * @return \StructType\KullaniciKartlariResponse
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\KullaniciKartlariResponse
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
