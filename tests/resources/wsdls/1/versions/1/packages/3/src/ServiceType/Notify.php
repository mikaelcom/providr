<?php

namespace Capture\ServiceType;

use SoapClient\SoapClientBase;

/**
 * This class stands for Notify ServiceType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Notify extends SoapClientBase
{
    /**
     * Method to call the operation originally named notifyCaptureResult
     * Meta informations extracted from the WSDL
     * - documentation: This operation allows the capture media service to send a notification with information about job completion to the endpoint specified in the notifyAt element of the job request.
     *
     * @uses SoapClientBase::getSoapClient()
     * @uses SoapClientBase::setResult()
     * @uses SoapClientBase::getResult()
     * @uses SoapClientBase::saveLastError()
     *
     * @param \Capture\StructType\CaptureNotificationType $in
     *
     * @return void|bool
     */
    public function notifyCaptureResult(\Capture\StructType\CaptureNotificationType $in)
    {
        try {
            $this->setResult(self::getSoapClient()->notifyCaptureResult($in));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named notifyFault
     * Meta informations extracted from the WSDL
     * - documentation: This operation allows the capture media service to send a fault notification with information about the job failure to the endpoint specified in the notifyAt element of the job request.
     *
     * @uses SoapClientBase::getSoapClient()
     * @uses SoapClientBase::setResult()
     * @uses SoapClientBase::getResult()
     * @uses SoapClientBase::saveLastError()
     *
     * @param \Capture\StructType\CaptureFaultNotificationType $fault
     *
     * @return void|bool
     */
    public function notifyFault(\Capture\StructType\CaptureFaultNotificationType $fault)
    {
        try {
            $this->setResult(self::getSoapClient()->notifyFault($fault));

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
