<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for NotificationResponse StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:NotificationResponse.
 */
class NotificationResponse extends AbstractStructBase
{
    /**
     * The Eposta
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $Eposta;
    /**
     * The Id
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var int
     */
    public $Id;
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
     * @var string
     */
    public $Notification;
    /**
     * The Status
     * Meta informations extracted from the WSDL
     * - minOccurs: 0.
     *
     * @var bool
     */
    public $Status;

    /**
     * Constructor method for NotificationResponse.
     *
     * @uses NotificationResponse::setEposta()
     * @uses NotificationResponse::setId()
     * @uses NotificationResponse::setMessage()
     * @uses NotificationResponse::setNotification()
     * @uses NotificationResponse::setStatus()
     *
     * @param string $eposta
     * @param int    $id
     * @param string $message
     * @param string $notification
     * @param bool   $status
     */
    public function __construct($eposta = null, $id = null, $message = null, $notification = null, $status = null)
    {
        $this
            ->setEposta($eposta)
            ->setId($id)
            ->setMessage($message)
            ->setNotification($notification)
            ->setStatus($status);
    }

    /**
     * Get Eposta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getEposta()
    {
        return isset($this->Eposta) ? $this->Eposta : null;
    }

    /**
     * Set Eposta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $eposta
     *
     * @return \StructType\NotificationResponse
     */
    public function setEposta($eposta = null)
    {
        // validation for constraint: string
        if (!is_null($eposta) && !is_string($eposta)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($eposta)), __LINE__);
        }
        if (is_null($eposta) || (is_array($eposta) && empty($eposta))) {
            unset($this->Eposta);
        } else {
            $this->Eposta = $eposta;
        }

        return $this;
    }

    /**
     * Get Id value.
     *
     * @return int|null
     */
    public function getId()
    {
        return $this->Id;
    }

    /**
     * Set Id value.
     *
     * @param int $id
     *
     * @return \StructType\NotificationResponse
     */
    public function setId($id = null)
    {
        // validation for constraint: int
        if (!is_null($id) && !is_numeric($id)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a numeric value, "%s" given', gettype($id)), __LINE__);
        }
        $this->Id = $id;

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
     * @return \StructType\NotificationResponse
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
     * @return string|null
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
     * @param string $notification
     *
     * @return \StructType\NotificationResponse
     */
    public function setNotification($notification = null)
    {
        // validation for constraint: string
        if (!is_null($notification) && !is_string($notification)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($notification)), __LINE__);
        }
        if (is_null($notification) || (is_array($notification) && empty($notification))) {
            unset($this->Notification);
        } else {
            $this->Notification = $notification;
        }

        return $this;
    }

    /**
     * Get Status value.
     *
     * @return bool|null
     */
    public function getStatus()
    {
        return $this->Status;
    }

    /**
     * Set Status value.
     *
     * @param bool $status
     *
     * @return \StructType\NotificationResponse
     */
    public function setStatus($status = null)
    {
        $this->Status = $status;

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
     * @return \StructType\NotificationResponse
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
