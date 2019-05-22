<?php

namespace Capture\StructType;

use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for AsyncEndpointType StructType
 * Meta informations extracted from the WSDL
 * - documentation: Provides endpoints where a service can send back a notification for a job completed or failed.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class AsyncEndpointType extends AbstractStructBase
{
    /**
     * The replyTo
     * Meta informations extracted from the WSDL
     * - documentation: Endpoint where the service sends notifications indicating the successful termination or cancellation of a job. Depending on the invoking client or business process, the endpoint for "faultTo" can be the same as the "replyTo" or it
     * can be different. | Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $replyTo;
    /**
     * The faultTo
     * Meta informations extracted from the WSDL
     * - documentation: Endpoint where the service sends the fault notification indicating the failure of a job. Depending on the invoking client or business process, the endpoint for "faultTo" can be the same as the "replyTo" or it can be different. |
     * Mandatory | Mandatory
     * - maxOccurs: 1
     * - minOccurs: 1.
     *
     * @var string
     */
    public $faultTo;

    /**
     * Constructor method for AsyncEndpointType.
     *
     * @uses AsyncEndpointType::setReplyTo()
     * @uses AsyncEndpointType::setFaultTo()
     *
     * @param string $replyTo
     * @param string $faultTo
     */
    public function __construct($replyTo = null, $faultTo = null)
    {
        $this
            ->setReplyTo($replyTo)
            ->setFaultTo($faultTo);
    }

    /**
     * Get replyTo value.
     *
     * @return string
     */
    public function getReplyTo()
    {
        return $this->replyTo;
    }

    /**
     * Set replyTo value.
     *
     * @param string $replyTo
     *
     * @return \Capture\StructType\AsyncEndpointType
     */
    public function setReplyTo($replyTo = null)
    {
        // validation for constraint: string
        if (!is_null($replyTo) && !is_string($replyTo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($replyTo)), __LINE__);
        }
        $this->replyTo = $replyTo;

        return $this;
    }

    /**
     * Get faultTo value.
     *
     * @return string
     */
    public function getFaultTo()
    {
        return $this->faultTo;
    }

    /**
     * Set faultTo value.
     *
     * @param string $faultTo
     *
     * @return \Capture\StructType\AsyncEndpointType
     */
    public function setFaultTo($faultTo = null)
    {
        // validation for constraint: string
        if (!is_null($faultTo) && !is_string($faultTo)) {
            throw new \InvalidArgumentException(sprintf('Invalid value, please provide a string, "%s" given', gettype($faultTo)), __LINE__);
        }
        $this->faultTo = $faultTo;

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
     * @return \Capture\StructType\AsyncEndpointType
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
