<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SendMailResponse StructType.
 */
class SendMailResponse extends AbstractStructBase
{
    /**
     * The SendMailResult
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\NotificationResponse
     */
    public $SendMailResult;

    /**
     * Constructor method for SendMailResponse.
     *
     * @uses SendMailResponse::setSendMailResult()
     *
     * @param \StructType\NotificationResponse $sendMailResult
     */
    public function __construct(\StructType\NotificationResponse $sendMailResult = null)
    {
        $this
            ->setSendMailResult($sendMailResult);
    }

    /**
     * Get SendMailResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\NotificationResponse|null
     */
    public function getSendMailResult()
    {
        return isset($this->SendMailResult) ? $this->SendMailResult : null;
    }

    /**
     * Set SendMailResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\NotificationResponse $sendMailResult
     *
     * @return \StructType\SendMailResponse
     */
    public function setSendMailResult(\StructType\NotificationResponse $sendMailResult = null)
    {
        if (is_null($sendMailResult) || (is_array($sendMailResult) && empty($sendMailResult))) {
            unset($this->SendMailResult);
        } else {
            $this->SendMailResult = $sendMailResult;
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
     * @return \StructType\SendMailResponse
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
