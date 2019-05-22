<?php

namespace StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for CreateRouteSyncMsgResponseBody StructType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:CreateRouteSyncMsgResponseBody.
 */
class CreateRouteSyncMsgResponseBody extends AbstractStructBase
{
    /**
     * The MessageBytes
     * Meta informations extracted from the WSDL
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var string
     */
    public $MessageBytes;

    /**
     * Constructor method for CreateRouteSyncMsgResponseBody.
     *
     * @uses CreateRouteSyncMsgResponseBody::setMessageBytes()
     *
     * @param string $messageBytes
     */
    public function __construct($messageBytes = null)
    {
        $this
            ->setMessageBytes($messageBytes);
    }

    /**
     * Get MessageBytes value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return string|null
     */
    public function getMessageBytes()
    {
        return isset($this->MessageBytes) ? $this->MessageBytes : null;
    }

    /**
     * Set MessageBytes value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @param string $messageBytes
     *
     * @return \StructType\CreateRouteSyncMsgResponseBody
     */
    public function setMessageBytes($messageBytes = null)
    {
        // validation for constraint: string
        if (!is_null($messageBytes) && !is_string($messageBytes)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($messageBytes)), __LINE__);
        }
        if (is_null($messageBytes) || (is_array($messageBytes) && empty($messageBytes))) {
            unset($this->MessageBytes);
        } else {
            $this->MessageBytes = $messageBytes;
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
     * @return \StructType\CreateRouteSyncMsgResponseBody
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
