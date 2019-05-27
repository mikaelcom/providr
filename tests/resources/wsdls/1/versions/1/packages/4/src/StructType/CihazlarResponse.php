<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CihazlarResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:CihazlarResponse.
 */
class CihazlarResponse extends AbstractStructBase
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
     * The birimAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $birimAdi;
    /**
     * The birimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $birimId;
    /**
     * The cihazAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $cihazAdi;
    /**
     * The cihazIp
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $cihazIp;

    /**
     * Constructor method for CihazlarResponse.
     *
     * @uses CihazlarResponse::setID()
     * @uses CihazlarResponse::setBirimAdi()
     * @uses CihazlarResponse::setBirimId()
     * @uses CihazlarResponse::setCihazAdi()
     * @uses CihazlarResponse::setCihazIp()
     *
     * @param int    $iD
     * @param string $birimAdi
     * @param int    $birimId
     * @param string $cihazAdi
     * @param string $cihazIp
     */
    public function __construct($iD = null, $birimAdi = null, $birimId = null, $cihazAdi = null, $cihazIp = null)
    {
        $this
            ->setID($iD)
            ->setBirimAdi($birimAdi)
            ->setBirimId($birimId)
            ->setCihazAdi($cihazAdi)
            ->setCihazIp($cihazIp);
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
     * @return \StructType\CihazlarResponse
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
     * Get birimAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimAdi()
    {
        return isset($this->birimAdi) ? $this->birimAdi : null;
    }

    /**
     * Set birimAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimAdi
     *
     * @return \StructType\CihazlarResponse
     */
    public function setBirimAdi($birimAdi = null)
    {
        // validation for constraint: string
        if (!is_null($birimAdi) && !is_string($birimAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimAdi)), __LINE__);
        }
        if (is_null($birimAdi) || (is_array($birimAdi) && empty($birimAdi))) {
            unset($this->birimAdi);
        } else {
            $this->birimAdi = $birimAdi;
        }

        return $this;
    }

    /**
     * Get birimId value.
     *
     * @return int|null
     */
    public function getBirimId()
    {
        return $this->birimId;
    }

    /**
     * Set birimId value.
     *
     * @param int $birimId
     *
     * @return \StructType\CihazlarResponse
     */
    public function setBirimId($birimId = null)
    {
        // validation for constraint: int
        if (!is_null($birimId) && !is_numeric($birimId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($birimId)), __LINE__);
        }
        $this->birimId = $birimId;

        return $this;
    }

    /**
     * Get cihazAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCihazAdi()
    {
        return isset($this->cihazAdi) ? $this->cihazAdi : null;
    }

    /**
     * Set cihazAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $cihazAdi
     *
     * @return \StructType\CihazlarResponse
     */
    public function setCihazAdi($cihazAdi = null)
    {
        // validation for constraint: string
        if (!is_null($cihazAdi) && !is_string($cihazAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($cihazAdi)), __LINE__);
        }
        if (is_null($cihazAdi) || (is_array($cihazAdi) && empty($cihazAdi))) {
            unset($this->cihazAdi);
        } else {
            $this->cihazAdi = $cihazAdi;
        }

        return $this;
    }

    /**
     * Get cihazIp value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCihazIp()
    {
        return isset($this->cihazIp) ? $this->cihazIp : null;
    }

    /**
     * Set cihazIp value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $cihazIp
     *
     * @return \StructType\CihazlarResponse
     */
    public function setCihazIp($cihazIp = null)
    {
        // validation for constraint: string
        if (!is_null($cihazIp) && !is_string($cihazIp)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($cihazIp)), __LINE__);
        }
        if (is_null($cihazIp) || (is_array($cihazIp) && empty($cihazIp))) {
            unset($this->cihazIp);
        } else {
            $this->cihazIp = $cihazIp;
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
     * @return \StructType\CihazlarResponse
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
