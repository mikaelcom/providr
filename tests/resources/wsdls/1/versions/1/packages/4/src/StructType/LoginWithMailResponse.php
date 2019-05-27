<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for LoginWithMailResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:LoginWithMailResponse.
 */
class LoginWithMailResponse extends AbstractStructBase
{
    /**
     * The EbysBirimID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var int
     */
    public $EbysBirimID;
    /**
     * The ExMessage
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $ExMessage;
    /**
     * The HasMailAdress
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $HasMailAdress;
    /**
     * The IsExMessage
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $IsExMessage;
    /**
     * The IsSuccess
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $IsSuccess;
    /**
     * The OgrenciAdSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $OgrenciAdSoyad;
    /**
     * The OgrenciGuid
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true
     * - pattern: [\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}
     * - type: tns:guid.
     *
     * @var string
     */
    public $OgrenciGuid;
    /**
     * The OgrenciID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $OgrenciID;
    /**
     * The PersonelAdSoyad
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $PersonelAdSoyad;
    /**
     * The SessionKey
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SessionKey;
    /**
     * The UserGuid
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true
     * - pattern: [\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}
     * - type: tns:guid.
     *
     * @var string
     */
    public $UserGuid;
    /**
     * The UserID
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $UserID;
    /**
     * The profilResmi
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $profilResmi;
    /**
     * The LoginWithMailResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\LoginWithMailResponse
     */
    public $LoginWithMailResult;

    /**
     * Constructor method for LoginWithMailResponse.
     *
     * @uses LoginWithMailResponse::setEbysBirimID()
     * @uses LoginWithMailResponse::setExMessage()
     * @uses LoginWithMailResponse::setHasMailAdress()
     * @uses LoginWithMailResponse::setIsExMessage()
     * @uses LoginWithMailResponse::setIsSuccess()
     * @uses LoginWithMailResponse::setOgrenciAdSoyad()
     * @uses LoginWithMailResponse::setOgrenciGuid()
     * @uses LoginWithMailResponse::setOgrenciID()
     * @uses LoginWithMailResponse::setPersonelAdSoyad()
     * @uses LoginWithMailResponse::setSessionKey()
     * @uses LoginWithMailResponse::setUserGuid()
     * @uses LoginWithMailResponse::setUserID()
     * @uses LoginWithMailResponse::setProfilResmi()
     * @uses LoginWithMailResponse::setLoginWithMailResult()
     *
     * @param int                               $ebysBirimID
     * @param string                            $exMessage
     * @param bool                              $hasMailAdress
     * @param bool                              $isExMessage
     * @param bool                              $isSuccess
     * @param string                            $ogrenciAdSoyad
     * @param string                            $ogrenciGuid
     * @param int                               $ogrenciID
     * @param string                            $personelAdSoyad
     * @param string                            $sessionKey
     * @param string                            $userGuid
     * @param int                               $userID
     * @param string                            $profilResmi
     * @param \StructType\LoginWithMailResponse $loginWithMailResult
     */
    public function __construct($ebysBirimID = null, $exMessage = null, $hasMailAdress = null, $isExMessage = null, $isSuccess = null, $ogrenciAdSoyad = null, $ogrenciGuid = null, $ogrenciID = null, $personelAdSoyad = null, $sessionKey = null, $userGuid = null, $userID = null, $profilResmi = null, \StructType\LoginWithMailResponse $loginWithMailResult = null)
    {
        $this
            ->setEbysBirimID($ebysBirimID)
            ->setExMessage($exMessage)
            ->setHasMailAdress($hasMailAdress)
            ->setIsExMessage($isExMessage)
            ->setIsSuccess($isSuccess)
            ->setOgrenciAdSoyad($ogrenciAdSoyad)
            ->setOgrenciGuid($ogrenciGuid)
            ->setOgrenciID($ogrenciID)
            ->setPersonelAdSoyad($personelAdSoyad)
            ->setSessionKey($sessionKey)
            ->setUserGuid($userGuid)
            ->setUserID($userID)
            ->setProfilResmi($profilResmi)
            ->setLoginWithMailResult($loginWithMailResult);
    }

    /**
     * Get EbysBirimID value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return int|null
     */
    public function getEbysBirimID()
    {
        return isset($this->EbysBirimID) ? $this->EbysBirimID : null;
    }

    /**
     * Set EbysBirimID value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param int $ebysBirimID
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setEbysBirimID($ebysBirimID = null)
    {
        // validation for constraint: int
        if (!is_null($ebysBirimID) && !is_numeric($ebysBirimID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ebysBirimID)), __LINE__);
        }
        if (is_null($ebysBirimID) || (is_array($ebysBirimID) && empty($ebysBirimID))) {
            unset($this->EbysBirimID);
        } else {
            $this->EbysBirimID = $ebysBirimID;
        }

        return $this;
    }

    /**
     * Get ExMessage value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getExMessage()
    {
        return isset($this->ExMessage) ? $this->ExMessage : null;
    }

    /**
     * Set ExMessage value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $exMessage
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setExMessage($exMessage = null)
    {
        // validation for constraint: string
        if (!is_null($exMessage) && !is_string($exMessage)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($exMessage)), __LINE__);
        }
        if (is_null($exMessage) || (is_array($exMessage) && empty($exMessage))) {
            unset($this->ExMessage);
        } else {
            $this->ExMessage = $exMessage;
        }

        return $this;
    }

    /**
     * Get HasMailAdress value.
     *
     * @return bool|null
     */
    public function getHasMailAdress()
    {
        return $this->HasMailAdress;
    }

    /**
     * Set HasMailAdress value.
     *
     * @param bool $hasMailAdress
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setHasMailAdress($hasMailAdress = null)
    {
        $this->HasMailAdress = $hasMailAdress;

        return $this;
    }

    /**
     * Get IsExMessage value.
     *
     * @return bool|null
     */
    public function getIsExMessage()
    {
        return $this->IsExMessage;
    }

    /**
     * Set IsExMessage value.
     *
     * @param bool $isExMessage
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setIsExMessage($isExMessage = null)
    {
        $this->IsExMessage = $isExMessage;

        return $this;
    }

    /**
     * Get IsSuccess value.
     *
     * @return bool|null
     */
    public function getIsSuccess()
    {
        return $this->IsSuccess;
    }

    /**
     * Set IsSuccess value.
     *
     * @param bool $isSuccess
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setIsSuccess($isSuccess = null)
    {
        $this->IsSuccess = $isSuccess;

        return $this;
    }

    /**
     * Get OgrenciAdSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getOgrenciAdSoyad()
    {
        return isset($this->OgrenciAdSoyad) ? $this->OgrenciAdSoyad : null;
    }

    /**
     * Set OgrenciAdSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $ogrenciAdSoyad
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setOgrenciAdSoyad($ogrenciAdSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($ogrenciAdSoyad) && !is_string($ogrenciAdSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ogrenciAdSoyad)), __LINE__);
        }
        if (is_null($ogrenciAdSoyad) || (is_array($ogrenciAdSoyad) && empty($ogrenciAdSoyad))) {
            unset($this->OgrenciAdSoyad);
        } else {
            $this->OgrenciAdSoyad = $ogrenciAdSoyad;
        }

        return $this;
    }

    /**
     * Get OgrenciGuid value.
     *
     * @return string|null
     */
    public function getOgrenciGuid()
    {
        return $this->OgrenciGuid;
    }

    /**
     * Set OgrenciGuid value.
     *
     * @param string $ogrenciGuid
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setOgrenciGuid($ogrenciGuid = null)
    {
        // validation for constraint: pattern
        if (is_scalar($ogrenciGuid) && !preg_match('/[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}/', $ogrenciGuid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a scalar value that matches "[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}", "%s" given', var_export($ogrenciGuid, true)), __LINE__);
        }
        // validation for constraint: string
        if (!is_null($ogrenciGuid) && !is_string($ogrenciGuid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($ogrenciGuid)), __LINE__);
        }
        $this->OgrenciGuid = $ogrenciGuid;

        return $this;
    }

    /**
     * Get OgrenciID value.
     *
     * @return int|null
     */
    public function getOgrenciID()
    {
        return $this->OgrenciID;
    }

    /**
     * Set OgrenciID value.
     *
     * @param int $ogrenciID
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setOgrenciID($ogrenciID = null)
    {
        // validation for constraint: int
        if (!is_null($ogrenciID) && !is_numeric($ogrenciID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($ogrenciID)), __LINE__);
        }
        $this->OgrenciID = $ogrenciID;

        return $this;
    }

    /**
     * Get PersonelAdSoyad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getPersonelAdSoyad()
    {
        return isset($this->PersonelAdSoyad) ? $this->PersonelAdSoyad : null;
    }

    /**
     * Set PersonelAdSoyad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $personelAdSoyad
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setPersonelAdSoyad($personelAdSoyad = null)
    {
        // validation for constraint: string
        if (!is_null($personelAdSoyad) && !is_string($personelAdSoyad)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($personelAdSoyad)), __LINE__);
        }
        if (is_null($personelAdSoyad) || (is_array($personelAdSoyad) && empty($personelAdSoyad))) {
            unset($this->PersonelAdSoyad);
        } else {
            $this->PersonelAdSoyad = $personelAdSoyad;
        }

        return $this;
    }

    /**
     * Get SessionKey value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSessionKey()
    {
        return isset($this->SessionKey) ? $this->SessionKey : null;
    }

    /**
     * Set SessionKey value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $sessionKey
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setSessionKey($sessionKey = null)
    {
        // validation for constraint: string
        if (!is_null($sessionKey) && !is_string($sessionKey)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sessionKey)), __LINE__);
        }
        if (is_null($sessionKey) || (is_array($sessionKey) && empty($sessionKey))) {
            unset($this->SessionKey);
        } else {
            $this->SessionKey = $sessionKey;
        }

        return $this;
    }

    /**
     * Get UserGuid value.
     *
     * @return string|null
     */
    public function getUserGuid()
    {
        return $this->UserGuid;
    }

    /**
     * Set UserGuid value.
     *
     * @param string $userGuid
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setUserGuid($userGuid = null)
    {
        // validation for constraint: pattern
        if (is_scalar($userGuid) && !preg_match('/[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}/', $userGuid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a scalar value that matches "[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}", "%s" given', var_export($userGuid, true)), __LINE__);
        }
        // validation for constraint: string
        if (!is_null($userGuid) && !is_string($userGuid)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($userGuid)), __LINE__);
        }
        $this->UserGuid = $userGuid;

        return $this;
    }

    /**
     * Get UserID value.
     *
     * @return int|null
     */
    public function getUserID()
    {
        return $this->UserID;
    }

    /**
     * Set UserID value.
     *
     * @param int $userID
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setUserID($userID = null)
    {
        // validation for constraint: int
        if (!is_null($userID) && !is_numeric($userID)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($userID)), __LINE__);
        }
        $this->UserID = $userID;

        return $this;
    }

    /**
     * Get profilResmi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getProfilResmi()
    {
        return isset($this->profilResmi) ? $this->profilResmi : null;
    }

    /**
     * Set profilResmi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $profilResmi
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setProfilResmi($profilResmi = null)
    {
        // validation for constraint: string
        if (!is_null($profilResmi) && !is_string($profilResmi)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($profilResmi)), __LINE__);
        }
        if (is_null($profilResmi) || (is_array($profilResmi) && empty($profilResmi))) {
            unset($this->profilResmi);
        } else {
            $this->profilResmi = $profilResmi;
        }

        return $this;
    }

    /**
     * Get LoginWithMailResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\LoginWithMailResponse|null
     */
    public function getLoginWithMailResult()
    {
        return isset($this->LoginWithMailResult) ? $this->LoginWithMailResult : null;
    }

    /**
     * Set LoginWithMailResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\LoginWithMailResponse $loginWithMailResult
     *
     * @return \StructType\LoginWithMailResponse
     */
    public function setLoginWithMailResult(\StructType\LoginWithMailResponse $loginWithMailResult = null)
    {
        if (is_null($loginWithMailResult) || (is_array($loginWithMailResult) && empty($loginWithMailResult))) {
            unset($this->LoginWithMailResult);
        } else {
            $this->LoginWithMailResult = $loginWithMailResult;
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
     * @return \StructType\LoginWithMailResponse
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
