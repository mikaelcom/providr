<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GoogleOrgUnitRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GoogleOrgUnitRequest.
 */
class GoogleOrgUnitRequest extends RequestBase
{
    /**
     * The BirimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $BirimId;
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
     * The Name
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Name;
    /**
     * The ParentOrgUnitPath
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ParentOrgUnitPath;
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
     * Constructor method for GoogleOrgUnitRequest.
     *
     * @uses GoogleOrgUnitRequest::setBirimId()
     * @uses GoogleOrgUnitRequest::setKullaniciAdi()
     * @uses GoogleOrgUnitRequest::setName()
     * @uses GoogleOrgUnitRequest::setParentOrgUnitPath()
     * @uses GoogleOrgUnitRequest::setSifre()
     *
     * @param int    $birimId
     * @param string $kullaniciAdi
     * @param string $name
     * @param string $parentOrgUnitPath
     * @param string $sifre
     */
    public function __construct($birimId = null, $kullaniciAdi = null, $name = null, $parentOrgUnitPath = null, $sifre = null)
    {
        $this
            ->setBirimId($birimId)
            ->setKullaniciAdi($kullaniciAdi)
            ->setName($name)
            ->setParentOrgUnitPath($parentOrgUnitPath)
            ->setSifre($sifre);
    }

    /**
     * Get BirimId value.
     *
     * @return int|null
     */
    public function getBirimId()
    {
        return $this->BirimId;
    }

    /**
     * Set BirimId value.
     *
     * @param int $birimId
     *
     * @return \StructType\GoogleOrgUnitRequest
     */
    public function setBirimId($birimId = null)
    {
        // validation for constraint: int
        if (!is_null($birimId) && !is_numeric($birimId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($birimId)), __LINE__);
        }
        $this->BirimId = $birimId;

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
     * @return \StructType\GoogleOrgUnitRequest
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
     * Get Name value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getName()
    {
        return isset($this->Name) ? $this->Name : null;
    }

    /**
     * Set Name value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $name
     *
     * @return \StructType\GoogleOrgUnitRequest
     */
    public function setName($name = null)
    {
        // validation for constraint: string
        if (!is_null($name) && !is_string($name)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($name)), __LINE__);
        }
        if (is_null($name) || (is_array($name) && empty($name))) {
            unset($this->Name);
        } else {
            $this->Name = $name;
        }

        return $this;
    }

    /**
     * Get ParentOrgUnitPath value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getParentOrgUnitPath()
    {
        return isset($this->ParentOrgUnitPath) ? $this->ParentOrgUnitPath : null;
    }

    /**
     * Set ParentOrgUnitPath value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $parentOrgUnitPath
     *
     * @return \StructType\GoogleOrgUnitRequest
     */
    public function setParentOrgUnitPath($parentOrgUnitPath = null)
    {
        // validation for constraint: string
        if (!is_null($parentOrgUnitPath) && !is_string($parentOrgUnitPath)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($parentOrgUnitPath)), __LINE__);
        }
        if (is_null($parentOrgUnitPath) || (is_array($parentOrgUnitPath) && empty($parentOrgUnitPath))) {
            unset($this->ParentOrgUnitPath);
        } else {
            $this->ParentOrgUnitPath = $parentOrgUnitPath;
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
     * @return \StructType\GoogleOrgUnitRequest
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
     * @return \StructType\GoogleOrgUnitRequest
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
