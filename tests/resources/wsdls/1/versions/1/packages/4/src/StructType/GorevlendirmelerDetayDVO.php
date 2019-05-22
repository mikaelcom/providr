<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for GorevlendirmelerDetayDVO StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:GorevlendirmelerDetayDVO.
 */
class GorevlendirmelerDetayDVO extends AbstractStructBase
{
    /**
     * The AdSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $AdSoyad;
    /**
     * The GorevlendirildigiBirimId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GorevlendirildigiBirimId;
    /**
     * The GorevlendirildigiBirimValue
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GorevlendirildigiBirimValue;
    /**
     * The GorevlendirmeMaddesiKod
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GorevlendirmeMaddesiKod;
    /**
     * The GorevlendirmeMaddesiValue
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $GorevlendirmeMaddesiValue;
    /**
     * The IdariGorevId
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $IdariGorevId;
    /**
     * The IdariGoreviValue
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $IdariGoreviValue;
    /**
     * The KisaUnvanAdi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KisaUnvanAdi;
    /**
     * The KurulIdariGorevText
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $KurulIdariGorevText;
    /**
     * The Mail
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Mail;
    /**
     * The ResimUrl
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ResimUrl;
    /**
     * The Unvan
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Unvan;
    /**
     * The gorevOrder
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $gorevOrder;

    /**
     * Constructor method for GorevlendirmelerDetayDVO.
     *
     * @uses GorevlendirmelerDetayDVO::setAdSoyad()
     * @uses GorevlendirmelerDetayDVO::setGorevlendirildigiBirimId()
     * @uses GorevlendirmelerDetayDVO::setGorevlendirildigiBirimValue()
     * @uses GorevlendirmelerDetayDVO::setGorevlendirmeMaddesiKod()
     * @uses GorevlendirmelerDetayDVO::setGorevlendirmeMaddesiValue()
     * @uses GorevlendirmelerDetayDVO::setIdariGorevId()
     * @uses GorevlendirmelerDetayDVO::setIdariGoreviValue()
     * @uses GorevlendirmelerDetayDVO::setKisaUnvanAdi()
     * @uses GorevlendirmelerDetayDVO::setKurulIdariGorevText()
     * @uses GorevlendirmelerDetayDVO::setMail()
     * @uses GorevlendirmelerDetayDVO::setResimUrl()
     * @uses GorevlendirmelerDetayDVO::setUnvan()
     * @uses GorevlendirmelerDetayDVO::setGorevOrder()
     *
     * @param string $adSoyad
     * @param string $gorevlendirildigiBirimId
     * @param string $gorevlendirildigiBirimValue
     * @param string $gorevlendirmeMaddesiKod
     * @param string $gorevlendirmeMaddesiValue
     * @param string $idariGorevId
     * @param string $idariGoreviValue
     * @param string $kisaUnvanAdi
     * @param string $kurulIdariGorevText
     * @param string $mail
     * @param string $resimUrl
     * @param string $unvan
     * @param int    $gorevOrder
     */
    public function __construct($adSoyad = null, $gorevlendirildigiBirimId = null, $gorevlendirildigiBirimValue = null, $gorevlendirmeMaddesiKod = null, $gorevlendirmeMaddesiValue = null, $idariGorevId = null, $idariGoreviValue = null, $kisaUnvanAdi = null, $kurulIdariGorevText = null, $mail = null, $resimUrl = null, $unvan = null, $gorevOrder = null)
    {
        $this
            ->setAdSoyad($adSoyad)
            ->setGorevlendirildigiBirimId($gorevlendirildigiBirimId)
            ->setGorevlendirildigiBirimValue($gorevlendirildigiBirimValue)
            ->setGorevlendirmeMaddesiKod($gorevlendirmeMaddesiKod)
            ->setGorevlendirmeMaddesiValue($gorevlendirmeMaddesiValue)
            ->setIdariGorevId($idariGorevId)
            ->setIdariGoreviValue($idariGoreviValue)
            ->setKisaUnvanAdi($kisaUnvanAdi)
            ->setKurulIdariGorevText($kurulIdariGorevText)
            ->setMail($mail)
            ->setResimUrl($resimUrl)
            ->setUnvan($unvan)
            ->setGorevOrder($gorevOrder);
    }

    /**
     * Get AdSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getAdSoyad()
    {
        return isset($this->AdSoyad) ? $this->AdSoyad : null;
    }

    /**
     * Set AdSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $adSoyad
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setAdSoyad($adSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($adSoyad) && !is_string($adSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($adSoyad)), __LINE__);
        }
        if (is_null($adSoyad) || (is_array($adSoyad) && empty($adSoyad))) {
            unset($this->AdSoyad);
        } else {
            $this->AdSoyad = $adSoyad;
        }

        return $this;
    }

    /**
     * Get GorevlendirildigiBirimId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGorevlendirildigiBirimId()
    {
        return isset($this->GorevlendirildigiBirimId) ? $this->GorevlendirildigiBirimId : null;
    }

    /**
     * Set GorevlendirildigiBirimId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $gorevlendirildigiBirimId
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setGorevlendirildigiBirimId($gorevlendirildigiBirimId = null)
    {
        // validation for constraint: string
        if (!is_null($gorevlendirildigiBirimId) && !is_string($gorevlendirildigiBirimId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($gorevlendirildigiBirimId)), __LINE__);
        }
        if (is_null($gorevlendirildigiBirimId) || (is_array($gorevlendirildigiBirimId) && empty($gorevlendirildigiBirimId))) {
            unset($this->GorevlendirildigiBirimId);
        } else {
            $this->GorevlendirildigiBirimId = $gorevlendirildigiBirimId;
        }

        return $this;
    }

    /**
     * Get GorevlendirildigiBirimValue value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGorevlendirildigiBirimValue()
    {
        return isset($this->GorevlendirildigiBirimValue) ? $this->GorevlendirildigiBirimValue : null;
    }

    /**
     * Set GorevlendirildigiBirimValue value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $gorevlendirildigiBirimValue
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setGorevlendirildigiBirimValue($gorevlendirildigiBirimValue = null)
    {
        // validation for constraint: string
        if (!is_null($gorevlendirildigiBirimValue) && !is_string($gorevlendirildigiBirimValue)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($gorevlendirildigiBirimValue)), __LINE__);
        }
        if (is_null($gorevlendirildigiBirimValue) || (is_array($gorevlendirildigiBirimValue) && empty($gorevlendirildigiBirimValue))) {
            unset($this->GorevlendirildigiBirimValue);
        } else {
            $this->GorevlendirildigiBirimValue = $gorevlendirildigiBirimValue;
        }

        return $this;
    }

    /**
     * Get GorevlendirmeMaddesiKod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGorevlendirmeMaddesiKod()
    {
        return isset($this->GorevlendirmeMaddesiKod) ? $this->GorevlendirmeMaddesiKod : null;
    }

    /**
     * Set GorevlendirmeMaddesiKod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $gorevlendirmeMaddesiKod
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setGorevlendirmeMaddesiKod($gorevlendirmeMaddesiKod = null)
    {
        // validation for constraint: string
        if (!is_null($gorevlendirmeMaddesiKod) && !is_string($gorevlendirmeMaddesiKod)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($gorevlendirmeMaddesiKod)), __LINE__);
        }
        if (is_null($gorevlendirmeMaddesiKod) || (is_array($gorevlendirmeMaddesiKod) && empty($gorevlendirmeMaddesiKod))) {
            unset($this->GorevlendirmeMaddesiKod);
        } else {
            $this->GorevlendirmeMaddesiKod = $gorevlendirmeMaddesiKod;
        }

        return $this;
    }

    /**
     * Get GorevlendirmeMaddesiValue value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getGorevlendirmeMaddesiValue()
    {
        return isset($this->GorevlendirmeMaddesiValue) ? $this->GorevlendirmeMaddesiValue : null;
    }

    /**
     * Set GorevlendirmeMaddesiValue value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $gorevlendirmeMaddesiValue
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setGorevlendirmeMaddesiValue($gorevlendirmeMaddesiValue = null)
    {
        // validation for constraint: string
        if (!is_null($gorevlendirmeMaddesiValue) && !is_string($gorevlendirmeMaddesiValue)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($gorevlendirmeMaddesiValue)), __LINE__);
        }
        if (is_null($gorevlendirmeMaddesiValue) || (is_array($gorevlendirmeMaddesiValue) && empty($gorevlendirmeMaddesiValue))) {
            unset($this->GorevlendirmeMaddesiValue);
        } else {
            $this->GorevlendirmeMaddesiValue = $gorevlendirmeMaddesiValue;
        }

        return $this;
    }

    /**
     * Get IdariGorevId value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getIdariGorevId()
    {
        return isset($this->IdariGorevId) ? $this->IdariGorevId : null;
    }

    /**
     * Set IdariGorevId value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $idariGorevId
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setIdariGorevId($idariGorevId = null)
    {
        // validation for constraint: string
        if (!is_null($idariGorevId) && !is_string($idariGorevId)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($idariGorevId)), __LINE__);
        }
        if (is_null($idariGorevId) || (is_array($idariGorevId) && empty($idariGorevId))) {
            unset($this->IdariGorevId);
        } else {
            $this->IdariGorevId = $idariGorevId;
        }

        return $this;
    }

    /**
     * Get IdariGoreviValue value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getIdariGoreviValue()
    {
        return isset($this->IdariGoreviValue) ? $this->IdariGoreviValue : null;
    }

    /**
     * Set IdariGoreviValue value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $idariGoreviValue
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setIdariGoreviValue($idariGoreviValue = null)
    {
        // validation for constraint: string
        if (!is_null($idariGoreviValue) && !is_string($idariGoreviValue)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($idariGoreviValue)), __LINE__);
        }
        if (is_null($idariGoreviValue) || (is_array($idariGoreviValue) && empty($idariGoreviValue))) {
            unset($this->IdariGoreviValue);
        } else {
            $this->IdariGoreviValue = $idariGoreviValue;
        }

        return $this;
    }

    /**
     * Get KisaUnvanAdi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKisaUnvanAdi()
    {
        return isset($this->KisaUnvanAdi) ? $this->KisaUnvanAdi : null;
    }

    /**
     * Set KisaUnvanAdi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kisaUnvanAdi
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setKisaUnvanAdi($kisaUnvanAdi = null)
    {
        // validation for constraint: string
        if (!is_null($kisaUnvanAdi) && !is_string($kisaUnvanAdi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kisaUnvanAdi)), __LINE__);
        }
        if (is_null($kisaUnvanAdi) || (is_array($kisaUnvanAdi) && empty($kisaUnvanAdi))) {
            unset($this->KisaUnvanAdi);
        } else {
            $this->KisaUnvanAdi = $kisaUnvanAdi;
        }

        return $this;
    }

    /**
     * Get KurulIdariGorevText value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getKurulIdariGorevText()
    {
        return isset($this->KurulIdariGorevText) ? $this->KurulIdariGorevText : null;
    }

    /**
     * Set KurulIdariGorevText value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $kurulIdariGorevText
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setKurulIdariGorevText($kurulIdariGorevText = null)
    {
        // validation for constraint: string
        if (!is_null($kurulIdariGorevText) && !is_string($kurulIdariGorevText)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($kurulIdariGorevText)), __LINE__);
        }
        if (is_null($kurulIdariGorevText) || (is_array($kurulIdariGorevText) && empty($kurulIdariGorevText))) {
            unset($this->KurulIdariGorevText);
        } else {
            $this->KurulIdariGorevText = $kurulIdariGorevText;
        }

        return $this;
    }

    /**
     * Get Mail value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMail()
    {
        return isset($this->Mail) ? $this->Mail : null;
    }

    /**
     * Set Mail value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $mail
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setMail($mail = null)
    {
        // validation for constraint: string
        if (!is_null($mail) && !is_string($mail)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($mail)), __LINE__);
        }
        if (is_null($mail) || (is_array($mail) && empty($mail))) {
            unset($this->Mail);
        } else {
            $this->Mail = $mail;
        }

        return $this;
    }

    /**
     * Get ResimUrl value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getResimUrl()
    {
        return isset($this->ResimUrl) ? $this->ResimUrl : null;
    }

    /**
     * Set ResimUrl value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $resimUrl
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setResimUrl($resimUrl = null)
    {
        // validation for constraint: string
        if (!is_null($resimUrl) && !is_string($resimUrl)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($resimUrl)), __LINE__);
        }
        if (is_null($resimUrl) || (is_array($resimUrl) && empty($resimUrl))) {
            unset($this->ResimUrl);
        } else {
            $this->ResimUrl = $resimUrl;
        }

        return $this;
    }

    /**
     * Get Unvan value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getUnvan()
    {
        return isset($this->Unvan) ? $this->Unvan : null;
    }

    /**
     * Set Unvan value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $unvan
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setUnvan($unvan = null)
    {
        // validation for constraint: string
        if (!is_null($unvan) && !is_string($unvan)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($unvan)), __LINE__);
        }
        if (is_null($unvan) || (is_array($unvan) && empty($unvan))) {
            unset($this->Unvan);
        } else {
            $this->Unvan = $unvan;
        }

        return $this;
    }

    /**
     * Get gorevOrder value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getGorevOrder()
    {
        return isset($this->gorevOrder) ? $this->gorevOrder : null;
    }

    /**
     * Set gorevOrder value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $gorevOrder
     *
     * @return \StructType\GorevlendirmelerDetayDVO
     */
    public function setGorevOrder($gorevOrder = null)
    {
        // validation for constraint: int
        if (!is_null($gorevOrder) && !is_numeric($gorevOrder)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($gorevOrder)), __LINE__);
        }
        if (is_null($gorevOrder) || (is_array($gorevOrder) && empty($gorevOrder))) {
            unset($this->gorevOrder);
        } else {
            $this->gorevOrder = $gorevOrder;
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
     * @return \StructType\GorevlendirmelerDetayDVO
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
