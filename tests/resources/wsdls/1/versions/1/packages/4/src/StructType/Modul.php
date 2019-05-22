<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Modul StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:Modul.
 */
class Modul extends AbstractStructBase
{
    /**
     * The ModulAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ModulAdi;
    /**
     * The ModulResim
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ModulResim;
    /**
     * The ModulYolu
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ModulYolu;

    /**
     * Constructor method for Modul.
     *
     * @uses Modul::setModulAdi()
     * @uses Modul::setModulResim()
     * @uses Modul::setModulYolu()
     *
     * @param string $modulAdi
     * @param string $modulResim
     * @param string $modulYolu
     */
    public function __construct($modulAdi = null, $modulResim = null, $modulYolu = null)
    {
        $this
            ->setModulAdi($modulAdi)
            ->setModulResim($modulResim)
            ->setModulYolu($modulYolu);
    }

    /**
     * Get ModulAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getModulAdi()
    {
        return isset($this->ModulAdi) ? $this->ModulAdi : null;
    }

    /**
     * Set ModulAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $modulAdi
     *
     * @return \StructType\Modul
     */
    public function setModulAdi($modulAdi = null)
    {
        // validation for constraint: string
        if (!is_null($modulAdi) && !is_string($modulAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($modulAdi)), __LINE__);
        }
        if (is_null($modulAdi) || (is_array($modulAdi) && empty($modulAdi))) {
            unset($this->ModulAdi);
        } else {
            $this->ModulAdi = $modulAdi;
        }

        return $this;
    }

    /**
     * Get ModulResim value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getModulResim()
    {
        return isset($this->ModulResim) ? $this->ModulResim : null;
    }

    /**
     * Set ModulResim value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $modulResim
     *
     * @return \StructType\Modul
     */
    public function setModulResim($modulResim = null)
    {
        // validation for constraint: string
        if (!is_null($modulResim) && !is_string($modulResim)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($modulResim)), __LINE__);
        }
        if (is_null($modulResim) || (is_array($modulResim) && empty($modulResim))) {
            unset($this->ModulResim);
        } else {
            $this->ModulResim = $modulResim;
        }

        return $this;
    }

    /**
     * Get ModulYolu value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getModulYolu()
    {
        return isset($this->ModulYolu) ? $this->ModulYolu : null;
    }

    /**
     * Set ModulYolu value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $modulYolu
     *
     * @return \StructType\Modul
     */
    public function setModulYolu($modulYolu = null)
    {
        // validation for constraint: string
        if (!is_null($modulYolu) && !is_string($modulYolu)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($modulYolu)), __LINE__);
        }
        if (is_null($modulYolu) || (is_array($modulYolu) && empty($modulYolu))) {
            unset($this->ModulYolu);
        } else {
            $this->ModulYolu = $modulYolu;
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
     * @return \StructType\Modul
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
