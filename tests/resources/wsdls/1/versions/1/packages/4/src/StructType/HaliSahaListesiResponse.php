<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for HaliSahaListesiResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:HaliSahaListesiResponse.
 */
class HaliSahaListesiResponse extends AbstractStructBase
{
    /**
     * The haliSahaBaslik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $haliSahaBaslik;
    /**
     * The haliSahaID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $haliSahaID;
    /**
     * The mekanBaslik
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $mekanBaslik;
    /**
     * The mekanID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $mekanID;

    /**
     * Constructor method for HaliSahaListesiResponse.
     *
     * @uses HaliSahaListesiResponse::setHaliSahaBaslik()
     * @uses HaliSahaListesiResponse::setHaliSahaID()
     * @uses HaliSahaListesiResponse::setMekanBaslik()
     * @uses HaliSahaListesiResponse::setMekanID()
     *
     * @param string $haliSahaBaslik
     * @param int    $haliSahaID
     * @param string $mekanBaslik
     * @param int    $mekanID
     */
    public function __construct($haliSahaBaslik = null, $haliSahaID = null, $mekanBaslik = null, $mekanID = null)
    {
        $this
            ->setHaliSahaBaslik($haliSahaBaslik)
            ->setHaliSahaID($haliSahaID)
            ->setMekanBaslik($mekanBaslik)
            ->setMekanID($mekanID);
    }

    /**
     * Get haliSahaBaslik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getHaliSahaBaslik()
    {
        return isset($this->haliSahaBaslik) ? $this->haliSahaBaslik : null;
    }

    /**
     * Set haliSahaBaslik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $haliSahaBaslik
     *
     * @return \StructType\HaliSahaListesiResponse
     */
    public function setHaliSahaBaslik($haliSahaBaslik = null)
    {
        // validation for constraint: string
        if (!is_null($haliSahaBaslik) && !is_string($haliSahaBaslik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($haliSahaBaslik)), __LINE__);
        }
        if (is_null($haliSahaBaslik) || (is_array($haliSahaBaslik) && empty($haliSahaBaslik))) {
            unset($this->haliSahaBaslik);
        } else {
            $this->haliSahaBaslik = $haliSahaBaslik;
        }

        return $this;
    }

    /**
     * Get haliSahaID value.
     *
     * @return int|null
     */
    public function getHaliSahaID()
    {
        return $this->haliSahaID;
    }

    /**
     * Set haliSahaID value.
     *
     * @param int $haliSahaID
     *
     * @return \StructType\HaliSahaListesiResponse
     */
    public function setHaliSahaID($haliSahaID = null)
    {
        // validation for constraint: int
        if (!is_null($haliSahaID) && !is_numeric($haliSahaID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($haliSahaID)), __LINE__);
        }
        $this->haliSahaID = $haliSahaID;

        return $this;
    }

    /**
     * Get mekanBaslik value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMekanBaslik()
    {
        return isset($this->mekanBaslik) ? $this->mekanBaslik : null;
    }

    /**
     * Set mekanBaslik value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $mekanBaslik
     *
     * @return \StructType\HaliSahaListesiResponse
     */
    public function setMekanBaslik($mekanBaslik = null)
    {
        // validation for constraint: string
        if (!is_null($mekanBaslik) && !is_string($mekanBaslik)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($mekanBaslik)), __LINE__);
        }
        if (is_null($mekanBaslik) || (is_array($mekanBaslik) && empty($mekanBaslik))) {
            unset($this->mekanBaslik);
        } else {
            $this->mekanBaslik = $mekanBaslik;
        }

        return $this;
    }

    /**
     * Get mekanID value.
     *
     * @return int|null
     */
    public function getMekanID()
    {
        return $this->mekanID;
    }

    /**
     * Set mekanID value.
     *
     * @param int $mekanID
     *
     * @return \StructType\HaliSahaListesiResponse
     */
    public function setMekanID($mekanID = null)
    {
        // validation for constraint: int
        if (!is_null($mekanID) && !is_numeric($mekanID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($mekanID)), __LINE__);
        }
        $this->mekanID = $mekanID;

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
     * @return \StructType\HaliSahaListesiResponse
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
