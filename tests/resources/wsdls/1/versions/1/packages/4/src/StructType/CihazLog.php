<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CihazLog StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:CihazLog.
 */
class CihazLog extends AbstractStructBase
{
    /**
     * The CevapKod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $CevapKod;
    /**
     * The EnrollNumber
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $EnrollNumber;
    /**
     * The HataMesaji
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $HataMesaji;
    /**
     * The InOutMode
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $InOutMode;
    /**
     * The KartNo
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KartNo;
    /**
     * The KayitTarihi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KayitTarihi;
    /**
     * The VerifyMode
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $VerifyMode;

    /**
     * Constructor method for CihazLog.
     *
     * @uses CihazLog::setCevapKod()
     * @uses CihazLog::setEnrollNumber()
     * @uses CihazLog::setHataMesaji()
     * @uses CihazLog::setInOutMode()
     * @uses CihazLog::setKartNo()
     * @uses CihazLog::setKayitTarihi()
     * @uses CihazLog::setVerifyMode()
     *
     * @param string $cevapKod
     * @param int    $enrollNumber
     * @param string $hataMesaji
     * @param int    $inOutMode
     * @param string $kartNo
     * @param string $kayitTarihi
     * @param int    $verifyMode
     */
    public function __construct($cevapKod = null, $enrollNumber = null, $hataMesaji = null, $inOutMode = null, $kartNo = null, $kayitTarihi = null, $verifyMode = null)
    {
        $this
            ->setCevapKod($cevapKod)
            ->setEnrollNumber($enrollNumber)
            ->setHataMesaji($hataMesaji)
            ->setInOutMode($inOutMode)
            ->setKartNo($kartNo)
            ->setKayitTarihi($kayitTarihi)
            ->setVerifyMode($verifyMode);
    }

    /**
     * Get CevapKod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCevapKod()
    {
        return isset($this->CevapKod) ? $this->CevapKod : null;
    }

    /**
     * Set CevapKod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $cevapKod
     *
     * @return \StructType\CihazLog
     */
    public function setCevapKod($cevapKod = null)
    {
        // validation for constraint: string
        if (!is_null($cevapKod) && !is_string($cevapKod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($cevapKod)), __LINE__);
        }
        if (is_null($cevapKod) || (is_array($cevapKod) && empty($cevapKod))) {
            unset($this->CevapKod);
        } else {
            $this->CevapKod = $cevapKod;
        }

        return $this;
    }

    /**
     * Get EnrollNumber value.
     *
     * @return int|null
     */
    public function getEnrollNumber()
    {
        return $this->EnrollNumber;
    }

    /**
     * Set EnrollNumber value.
     *
     * @param int $enrollNumber
     *
     * @return \StructType\CihazLog
     */
    public function setEnrollNumber($enrollNumber = null)
    {
        // validation for constraint: int
        if (!is_null($enrollNumber) && !is_numeric($enrollNumber)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($enrollNumber)), __LINE__);
        }
        $this->EnrollNumber = $enrollNumber;

        return $this;
    }

    /**
     * Get HataMesaji value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getHataMesaji()
    {
        return isset($this->HataMesaji) ? $this->HataMesaji : null;
    }

    /**
     * Set HataMesaji value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $hataMesaji
     *
     * @return \StructType\CihazLog
     */
    public function setHataMesaji($hataMesaji = null)
    {
        // validation for constraint: string
        if (!is_null($hataMesaji) && !is_string($hataMesaji)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($hataMesaji)), __LINE__);
        }
        if (is_null($hataMesaji) || (is_array($hataMesaji) && empty($hataMesaji))) {
            unset($this->HataMesaji);
        } else {
            $this->HataMesaji = $hataMesaji;
        }

        return $this;
    }

    /**
     * Get InOutMode value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getInOutMode()
    {
        return isset($this->InOutMode) ? $this->InOutMode : null;
    }

    /**
     * Set InOutMode value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $inOutMode
     *
     * @return \StructType\CihazLog
     */
    public function setInOutMode($inOutMode = null)
    {
        // validation for constraint: int
        if (!is_null($inOutMode) && !is_numeric($inOutMode)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($inOutMode)), __LINE__);
        }
        if (is_null($inOutMode) || (is_array($inOutMode) && empty($inOutMode))) {
            unset($this->InOutMode);
        } else {
            $this->InOutMode = $inOutMode;
        }

        return $this;
    }

    /**
     * Get KartNo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKartNo()
    {
        return isset($this->KartNo) ? $this->KartNo : null;
    }

    /**
     * Set KartNo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kartNo
     *
     * @return \StructType\CihazLog
     */
    public function setKartNo($kartNo = null)
    {
        // validation for constraint: string
        if (!is_null($kartNo) && !is_string($kartNo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kartNo)), __LINE__);
        }
        if (is_null($kartNo) || (is_array($kartNo) && empty($kartNo))) {
            unset($this->KartNo);
        } else {
            $this->KartNo = $kartNo;
        }

        return $this;
    }

    /**
     * Get KayitTarihi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKayitTarihi()
    {
        return isset($this->KayitTarihi) ? $this->KayitTarihi : null;
    }

    /**
     * Set KayitTarihi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kayitTarihi
     *
     * @return \StructType\CihazLog
     */
    public function setKayitTarihi($kayitTarihi = null)
    {
        // validation for constraint: string
        if (!is_null($kayitTarihi) && !is_string($kayitTarihi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kayitTarihi)), __LINE__);
        }
        if (is_null($kayitTarihi) || (is_array($kayitTarihi) && empty($kayitTarihi))) {
            unset($this->KayitTarihi);
        } else {
            $this->KayitTarihi = $kayitTarihi;
        }

        return $this;
    }

    /**
     * Get VerifyMode value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getVerifyMode()
    {
        return isset($this->VerifyMode) ? $this->VerifyMode : null;
    }

    /**
     * Set VerifyMode value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $verifyMode
     *
     * @return \StructType\CihazLog
     */
    public function setVerifyMode($verifyMode = null)
    {
        // validation for constraint: int
        if (!is_null($verifyMode) && !is_numeric($verifyMode)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($verifyMode)), __LINE__);
        }
        if (is_null($verifyMode) || (is_array($verifyMode) && empty($verifyMode))) {
            unset($this->VerifyMode);
        } else {
            $this->VerifyMode = $verifyMode;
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
     * @return \StructType\CihazLog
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
