<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BirimDVO StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:BirimDVO.
 */
class BirimDVO extends AbstractStructBase
{
    /**
     * The BirimAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimAdi;
    /**
     * The BirimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimId;
    /**
     * The BirimKodu
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimKodu;
    /**
     * The BirimTipId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimTipId;
    /**
     * The BirimTipi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimTipi;
    /**
     * The Eposta1
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Eposta1;
    /**
     * The Eposta2
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Eposta2;
    /**
     * The UstBirimID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $UstBirimID;

    /**
     * Constructor method for BirimDVO.
     *
     * @uses BirimDVO::setBirimAdi()
     * @uses BirimDVO::setBirimId()
     * @uses BirimDVO::setBirimKodu()
     * @uses BirimDVO::setBirimTipId()
     * @uses BirimDVO::setBirimTipi()
     * @uses BirimDVO::setEposta1()
     * @uses BirimDVO::setEposta2()
     * @uses BirimDVO::setUstBirimID()
     *
     * @param string $birimAdi
     * @param string $birimId
     * @param string $birimKodu
     * @param string $birimTipId
     * @param string $birimTipi
     * @param string $eposta1
     * @param string $eposta2
     * @param string $ustBirimID
     */
    public function __construct($birimAdi = null, $birimId = null, $birimKodu = null, $birimTipId = null, $birimTipi = null, $eposta1 = null, $eposta2 = null, $ustBirimID = null)
    {
        $this
            ->setBirimAdi($birimAdi)
            ->setBirimId($birimId)
            ->setBirimKodu($birimKodu)
            ->setBirimTipId($birimTipId)
            ->setBirimTipi($birimTipi)
            ->setEposta1($eposta1)
            ->setEposta2($eposta2)
            ->setUstBirimID($ustBirimID);
    }

    /**
     * Get BirimAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimAdi()
    {
        return isset($this->BirimAdi) ? $this->BirimAdi : null;
    }

    /**
     * Set BirimAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimAdi
     *
     * @return \StructType\BirimDVO
     */
    public function setBirimAdi($birimAdi = null)
    {
        // validation for constraint: string
        if (!is_null($birimAdi) && !is_string($birimAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimAdi)), __LINE__);
        }
        if (is_null($birimAdi) || (is_array($birimAdi) && empty($birimAdi))) {
            unset($this->BirimAdi);
        } else {
            $this->BirimAdi = $birimAdi;
        }

        return $this;
    }

    /**
     * Get BirimId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimId()
    {
        return isset($this->BirimId) ? $this->BirimId : null;
    }

    /**
     * Set BirimId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimId
     *
     * @return \StructType\BirimDVO
     */
    public function setBirimId($birimId = null)
    {
        // validation for constraint: string
        if (!is_null($birimId) && !is_string($birimId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimId)), __LINE__);
        }
        if (is_null($birimId) || (is_array($birimId) && empty($birimId))) {
            unset($this->BirimId);
        } else {
            $this->BirimId = $birimId;
        }

        return $this;
    }

    /**
     * Get BirimKodu value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimKodu()
    {
        return isset($this->BirimKodu) ? $this->BirimKodu : null;
    }

    /**
     * Set BirimKodu value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimKodu
     *
     * @return \StructType\BirimDVO
     */
    public function setBirimKodu($birimKodu = null)
    {
        // validation for constraint: string
        if (!is_null($birimKodu) && !is_string($birimKodu)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimKodu)), __LINE__);
        }
        if (is_null($birimKodu) || (is_array($birimKodu) && empty($birimKodu))) {
            unset($this->BirimKodu);
        } else {
            $this->BirimKodu = $birimKodu;
        }

        return $this;
    }

    /**
     * Get BirimTipId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimTipId()
    {
        return isset($this->BirimTipId) ? $this->BirimTipId : null;
    }

    /**
     * Set BirimTipId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimTipId
     *
     * @return \StructType\BirimDVO
     */
    public function setBirimTipId($birimTipId = null)
    {
        // validation for constraint: string
        if (!is_null($birimTipId) && !is_string($birimTipId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimTipId)), __LINE__);
        }
        if (is_null($birimTipId) || (is_array($birimTipId) && empty($birimTipId))) {
            unset($this->BirimTipId);
        } else {
            $this->BirimTipId = $birimTipId;
        }

        return $this;
    }

    /**
     * Get BirimTipi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimTipi()
    {
        return isset($this->BirimTipi) ? $this->BirimTipi : null;
    }

    /**
     * Set BirimTipi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimTipi
     *
     * @return \StructType\BirimDVO
     */
    public function setBirimTipi($birimTipi = null)
    {
        // validation for constraint: string
        if (!is_null($birimTipi) && !is_string($birimTipi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimTipi)), __LINE__);
        }
        if (is_null($birimTipi) || (is_array($birimTipi) && empty($birimTipi))) {
            unset($this->BirimTipi);
        } else {
            $this->BirimTipi = $birimTipi;
        }

        return $this;
    }

    /**
     * Get Eposta1 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEposta1()
    {
        return isset($this->Eposta1) ? $this->Eposta1 : null;
    }

    /**
     * Set Eposta1 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eposta1
     *
     * @return \StructType\BirimDVO
     */
    public function setEposta1($eposta1 = null)
    {
        // validation for constraint: string
        if (!is_null($eposta1) && !is_string($eposta1)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eposta1)), __LINE__);
        }
        if (is_null($eposta1) || (is_array($eposta1) && empty($eposta1))) {
            unset($this->Eposta1);
        } else {
            $this->Eposta1 = $eposta1;
        }

        return $this;
    }

    /**
     * Get Eposta2 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEposta2()
    {
        return isset($this->Eposta2) ? $this->Eposta2 : null;
    }

    /**
     * Set Eposta2 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eposta2
     *
     * @return \StructType\BirimDVO
     */
    public function setEposta2($eposta2 = null)
    {
        // validation for constraint: string
        if (!is_null($eposta2) && !is_string($eposta2)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eposta2)), __LINE__);
        }
        if (is_null($eposta2) || (is_array($eposta2) && empty($eposta2))) {
            unset($this->Eposta2);
        } else {
            $this->Eposta2 = $eposta2;
        }

        return $this;
    }

    /**
     * Get UstBirimID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getUstBirimID()
    {
        return isset($this->UstBirimID) ? $this->UstBirimID : null;
    }

    /**
     * Set UstBirimID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ustBirimID
     *
     * @return \StructType\BirimDVO
     */
    public function setUstBirimID($ustBirimID = null)
    {
        // validation for constraint: string
        if (!is_null($ustBirimID) && !is_string($ustBirimID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ustBirimID)), __LINE__);
        }
        if (is_null($ustBirimID) || (is_array($ustBirimID) && empty($ustBirimID))) {
            unset($this->UstBirimID);
        } else {
            $this->UstBirimID = $ustBirimID;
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
     * @return \StructType\BirimDVO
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
