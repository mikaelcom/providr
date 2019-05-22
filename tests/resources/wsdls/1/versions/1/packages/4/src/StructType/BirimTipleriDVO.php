<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for BirimTipleriDVO StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:BirimTipleriDVO.
 */
class BirimTipleriDVO extends AbstractStructBase
{
    /**
     * The BirimTipAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $BirimTipAdi;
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
     * Constructor method for BirimTipleriDVO.
     *
     * @uses BirimTipleriDVO::setBirimTipAdi()
     * @uses BirimTipleriDVO::setBirimTipId()
     *
     * @param string $birimTipAdi
     * @param string $birimTipId
     */
    public function __construct($birimTipAdi = null, $birimTipId = null)
    {
        $this
            ->setBirimTipAdi($birimTipAdi)
            ->setBirimTipId($birimTipId);
    }

    /**
     * Get BirimTipAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBirimTipAdi()
    {
        return isset($this->BirimTipAdi) ? $this->BirimTipAdi : null;
    }

    /**
     * Set BirimTipAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $birimTipAdi
     *
     * @return \StructType\BirimTipleriDVO
     */
    public function setBirimTipAdi($birimTipAdi = null)
    {
        // validation for constraint: string
        if (!is_null($birimTipAdi) && !is_string($birimTipAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($birimTipAdi)), __LINE__);
        }
        if (is_null($birimTipAdi) || (is_array($birimTipAdi) && empty($birimTipAdi))) {
            unset($this->BirimTipAdi);
        } else {
            $this->BirimTipAdi = $birimTipAdi;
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
     * @return \StructType\BirimTipleriDVO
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
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructBase::__set_state()
     *
     * @uses AbstractStructBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \StructType\BirimTipleriDVO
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
