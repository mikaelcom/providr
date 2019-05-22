<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for PersonelOgrenciTCKimlikResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:PersonelOgrenciTCKimlikResponse.
 */
class PersonelOgrenciTCKimlikResponse extends AbstractStructBase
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
     * The bakiye
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $bakiye;
    /**
     * The isPersonel
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $isPersonel;
    /**
     * The kayitBulundu
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $kayitBulundu;
    /**
     * The ogrenciNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ogrenciNo;
    /**
     * The sicilNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $sicilNo;

    /**
     * Constructor method for PersonelOgrenciTCKimlikResponse.
     *
     * @uses PersonelOgrenciTCKimlikResponse::setAdSoyad()
     * @uses PersonelOgrenciTCKimlikResponse::setBakiye()
     * @uses PersonelOgrenciTCKimlikResponse::setIsPersonel()
     * @uses PersonelOgrenciTCKimlikResponse::setKayitBulundu()
     * @uses PersonelOgrenciTCKimlikResponse::setOgrenciNo()
     * @uses PersonelOgrenciTCKimlikResponse::setSicilNo()
     *
     * @param string $adSoyad
     * @param string $bakiye
     * @param bool   $isPersonel
     * @param bool   $kayitBulundu
     * @param string $ogrenciNo
     * @param string $sicilNo
     */
    public function __construct($adSoyad = null, $bakiye = null, $isPersonel = null, $kayitBulundu = null, $ogrenciNo = null, $sicilNo = null)
    {
        $this
            ->setAdSoyad($adSoyad)
            ->setBakiye($bakiye)
            ->setIsPersonel($isPersonel)
            ->setKayitBulundu($kayitBulundu)
            ->setOgrenciNo($ogrenciNo)
            ->setSicilNo($sicilNo);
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
     * @return \StructType\PersonelOgrenciTCKimlikResponse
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
     * Get bakiye value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBakiye()
    {
        return isset($this->bakiye) ? $this->bakiye : null;
    }

    /**
     * Set bakiye value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $bakiye
     *
     * @return \StructType\PersonelOgrenciTCKimlikResponse
     */
    public function setBakiye($bakiye = null)
    {
        // validation for constraint: string
        if (!is_null($bakiye) && !is_string($bakiye)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bakiye)), __LINE__);
        }
        if (is_null($bakiye) || (is_array($bakiye) && empty($bakiye))) {
            unset($this->bakiye);
        } else {
            $this->bakiye = $bakiye;
        }

        return $this;
    }

    /**
     * Get isPersonel value.
     *
     * @return bool|null
     */
    public function getIsPersonel()
    {
        return $this->isPersonel;
    }

    /**
     * Set isPersonel value.
     *
     * @param bool $isPersonel
     *
     * @return \StructType\PersonelOgrenciTCKimlikResponse
     */
    public function setIsPersonel($isPersonel = null)
    {
        $this->isPersonel = $isPersonel;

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
     * @return \StructType\PersonelOgrenciTCKimlikResponse
     */
    public function setKayitBulundu($kayitBulundu = null)
    {
        $this->kayitBulundu = $kayitBulundu;

        return $this;
    }

    /**
     * Get ogrenciNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOgrenciNo()
    {
        return isset($this->ogrenciNo) ? $this->ogrenciNo : null;
    }

    /**
     * Set ogrenciNo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ogrenciNo
     *
     * @return \StructType\PersonelOgrenciTCKimlikResponse
     */
    public function setOgrenciNo($ogrenciNo = null)
    {
        // validation for constraint: string
        if (!is_null($ogrenciNo) && !is_string($ogrenciNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ogrenciNo)), __LINE__);
        }
        if (is_null($ogrenciNo) || (is_array($ogrenciNo) && empty($ogrenciNo))) {
            unset($this->ogrenciNo);
        } else {
            $this->ogrenciNo = $ogrenciNo;
        }

        return $this;
    }

    /**
     * Get sicilNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSicilNo()
    {
        return isset($this->sicilNo) ? $this->sicilNo : null;
    }

    /**
     * Set sicilNo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $sicilNo
     *
     * @return \StructType\PersonelOgrenciTCKimlikResponse
     */
    public function setSicilNo($sicilNo = null)
    {
        // validation for constraint: string
        if (!is_null($sicilNo) && !is_string($sicilNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sicilNo)), __LINE__);
        }
        if (is_null($sicilNo) || (is_array($sicilNo) && empty($sicilNo))) {
            unset($this->sicilNo);
        } else {
            $this->sicilNo = $sicilNo;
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
     * @return \StructType\PersonelOgrenciTCKimlikResponse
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
