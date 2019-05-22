<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SendMailRequest StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:SendMailRequest.
 */
class SendMailRequest extends AbstractStructBase
{
    /**
     * The Bcc
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Bcc;
    /**
     * The Cc
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Cc;
    /**
     * The From
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $From;
    /**
     * The FromFullName
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $FromFullName;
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
     * The Message
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Message;
    /**
     * The Notification
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\NotificationResponse
     */
    public $Notification;
    /**
     * The SendMailWhichAccount
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $SendMailWhichAccount;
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
     * The Subject
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Subject;
    /**
     * The To
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $To;

    /**
     * Constructor method for SendMailRequest.
     *
     * @uses SendMailRequest::setBcc()
     * @uses SendMailRequest::setCc()
     * @uses SendMailRequest::setFrom()
     * @uses SendMailRequest::setFromFullName()
     * @uses SendMailRequest::setKullaniciAdi()
     * @uses SendMailRequest::setMessage()
     * @uses SendMailRequest::setNotification()
     * @uses SendMailRequest::setSendMailWhichAccount()
     * @uses SendMailRequest::setSifre()
     * @uses SendMailRequest::setSubject()
     * @uses SendMailRequest::setTo()
     *
     * @param string                           $bcc
     * @param string                           $cc
     * @param string                           $from
     * @param string                           $fromFullName
     * @param string                           $kullaniciAdi
     * @param string                           $message
     * @param \StructType\NotificationResponse $notification
     * @param string                           $sendMailWhichAccount
     * @param string                           $sifre
     * @param string                           $subject
     * @param string                           $to
     */
    public function __construct($bcc = null, $cc = null, $from = null, $fromFullName = null, $kullaniciAdi = null, $message = null, \StructType\NotificationResponse $notification = null, $sendMailWhichAccount = null, $sifre = null, $subject = null, $to = null)
    {
        $this
            ->setBcc($bcc)
            ->setCc($cc)
            ->setFrom($from)
            ->setFromFullName($fromFullName)
            ->setKullaniciAdi($kullaniciAdi)
            ->setMessage($message)
            ->setNotification($notification)
            ->setSendMailWhichAccount($sendMailWhichAccount)
            ->setSifre($sifre)
            ->setSubject($subject)
            ->setTo($to);
    }

    /**
     * Get Bcc value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getBcc()
    {
        return isset($this->Bcc) ? $this->Bcc : null;
    }

    /**
     * Set Bcc value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $bcc
     *
     * @return \StructType\SendMailRequest
     */
    public function setBcc($bcc = null)
    {
        // validation for constraint: string
        if (!is_null($bcc) && !is_string($bcc)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($bcc)), __LINE__);
        }
        if (is_null($bcc) || (is_array($bcc) && empty($bcc))) {
            unset($this->Bcc);
        } else {
            $this->Bcc = $bcc;
        }

        return $this;
    }

    /**
     * Get Cc value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getCc()
    {
        return isset($this->Cc) ? $this->Cc : null;
    }

    /**
     * Set Cc value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $cc
     *
     * @return \StructType\SendMailRequest
     */
    public function setCc($cc = null)
    {
        // validation for constraint: string
        if (!is_null($cc) && !is_string($cc)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($cc)), __LINE__);
        }
        if (is_null($cc) || (is_array($cc) && empty($cc))) {
            unset($this->Cc);
        } else {
            $this->Cc = $cc;
        }

        return $this;
    }

    /**
     * Get From value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getFrom()
    {
        return isset($this->From) ? $this->From : null;
    }

    /**
     * Set From value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $from
     *
     * @return \StructType\SendMailRequest
     */
    public function setFrom($from = null)
    {
        // validation for constraint: string
        if (!is_null($from) && !is_string($from)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($from)), __LINE__);
        }
        if (is_null($from) || (is_array($from) && empty($from))) {
            unset($this->From);
        } else {
            $this->From = $from;
        }

        return $this;
    }

    /**
     * Get FromFullName value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getFromFullName()
    {
        return isset($this->FromFullName) ? $this->FromFullName : null;
    }

    /**
     * Set FromFullName value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $fromFullName
     *
     * @return \StructType\SendMailRequest
     */
    public function setFromFullName($fromFullName = null)
    {
        // validation for constraint: string
        if (!is_null($fromFullName) && !is_string($fromFullName)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($fromFullName)), __LINE__);
        }
        if (is_null($fromFullName) || (is_array($fromFullName) && empty($fromFullName))) {
            unset($this->FromFullName);
        } else {
            $this->FromFullName = $fromFullName;
        }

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
     * @return \StructType\SendMailRequest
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
     * Get Message value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMessage()
    {
        return isset($this->Message) ? $this->Message : null;
    }

    /**
     * Set Message value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $message
     *
     * @return \StructType\SendMailRequest
     */
    public function setMessage($message = null)
    {
        // validation for constraint: string
        if (!is_null($message) && !is_string($message)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($message)), __LINE__);
        }
        if (is_null($message) || (is_array($message) && empty($message))) {
            unset($this->Message);
        } else {
            $this->Message = $message;
        }

        return $this;
    }

    /**
     * Get Notification value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\NotificationResponse|null
     */
    public function getNotification()
    {
        return isset($this->Notification) ? $this->Notification : null;
    }

    /**
     * Set Notification value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\NotificationResponse $notification
     *
     * @return \StructType\SendMailRequest
     */
    public function setNotification(\StructType\NotificationResponse $notification = null)
    {
        if (is_null($notification) || (is_array($notification) && empty($notification))) {
            unset($this->Notification);
        } else {
            $this->Notification = $notification;
        }

        return $this;
    }

    /**
     * Get SendMailWhichAccount value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSendMailWhichAccount()
    {
        return isset($this->SendMailWhichAccount) ? $this->SendMailWhichAccount : null;
    }

    /**
     * Set SendMailWhichAccount value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $sendMailWhichAccount
     *
     * @return \StructType\SendMailRequest
     */
    public function setSendMailWhichAccount($sendMailWhichAccount = null)
    {
        // validation for constraint: string
        if (!is_null($sendMailWhichAccount) && !is_string($sendMailWhichAccount)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($sendMailWhichAccount)), __LINE__);
        }
        if (is_null($sendMailWhichAccount) || (is_array($sendMailWhichAccount) && empty($sendMailWhichAccount))) {
            unset($this->SendMailWhichAccount);
        } else {
            $this->SendMailWhichAccount = $sendMailWhichAccount;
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
     * @return \StructType\SendMailRequest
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
     * Get Subject value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getSubject()
    {
        return isset($this->Subject) ? $this->Subject : null;
    }

    /**
     * Set Subject value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $subject
     *
     * @return \StructType\SendMailRequest
     */
    public function setSubject($subject = null)
    {
        // validation for constraint: string
        if (!is_null($subject) && !is_string($subject)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($subject)), __LINE__);
        }
        if (is_null($subject) || (is_array($subject) && empty($subject))) {
            unset($this->Subject);
        } else {
            $this->Subject = $subject;
        }

        return $this;
    }

    /**
     * Get To value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getTo()
    {
        return isset($this->To) ? $this->To : null;
    }

    /**
     * Set To value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $to
     *
     * @return \StructType\SendMailRequest
     */
    public function setTo($to = null)
    {
        // validation for constraint: string
        if (!is_null($to) && !is_string($to)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($to)), __LINE__);
        }
        if (is_null($to) || (is_array($to) && empty($to))) {
            unset($this->To);
        } else {
            $this->To = $to;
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
     * @return \StructType\SendMailRequest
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
