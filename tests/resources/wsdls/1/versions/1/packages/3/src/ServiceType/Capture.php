<?php

namespace Capture\ServiceType;

use SoapClient\SoapClientBase;

/**
 * This class stands for Capture ServiceType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Capture extends SoapClientBase
{
    /**
     * Method to call the operation originally named capture
     * Meta informations extracted from the WSDL
     * - documentation: This operation allows to capture media content for the capture media service.
     *
     * @uses SoapClientBase::getSoapClient()
     * @uses SoapClientBase::setResult()
     * @uses SoapClientBase::getResult()
     * @uses SoapClientBase::saveLastError()
     *
     * @param \Capture\StructType\CaptureRequestType $in
     *
     * @return \Capture\StructType\CaptureResponseType|bool
     */
    public function capture(\Capture\StructType\CaptureRequestType $in)
    {
        try {
            $this->setResult(self::getSoapClient()->capture($in));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Returns the result.
     *
     * @see SoapClientBase::getResult()
     *
     * @return \Capture\StructType\CaptureResponseType
     */
    public function getResult()
    {
        return parent::getResult();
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
