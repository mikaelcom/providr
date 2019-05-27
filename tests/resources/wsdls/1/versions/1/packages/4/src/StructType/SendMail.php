<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for SendMail StructType.
 */
class SendMail extends AbstractStructBase
{
    /**
     * The sendMail
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\SendMailRequest
     */
    public $sendMail;

    /**
     * Constructor method for SendMail.
     *
     * @uses SendMail::setSendMail()
     *
     * @param \StructType\SendMailRequest $sendMail
     */
    public function __construct(\StructType\SendMailRequest $sendMail = null)
    {
        $this
            ->setSendMail($sendMail);
    }

    /**
     * Get sendMail value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\SendMailRequest|null
     */
    public function getSendMail()
    {
        return isset($this->sendMail) ? $this->sendMail : null;
    }

    /**
     * Set sendMail value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param \StructType\SendMailRequest $sendMail
     *
     * @return \StructType\SendMail
     */
    public function setSendMail(\StructType\SendMailRequest $sendMail = null)
    {
        if (is_null($sendMail) || (is_array($sendMail) && empty($sendMail))) {
            unset($this->sendMail);
        } else {
            $this->sendMail = $sendMail;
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
     * @return \StructType\SendMail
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
