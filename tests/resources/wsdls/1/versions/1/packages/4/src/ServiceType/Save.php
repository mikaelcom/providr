<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Save ServiceType.
 */
class Save extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named SaveKrediKartiOdemeLogWithUygulama.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\SaveKrediKartiOdemeLogWithUygulama $parameters
     *
     * @return \StructType\SaveKrediKartiOdemeLogWithUygulamaResponse|bool
     */
    public function SaveKrediKartiOdemeLogWithUygulama(\StructType\SaveKrediKartiOdemeLogWithUygulama $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->SaveKrediKartiOdemeLogWithUygulama($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named SaveKrediKartiOdemeLog.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\SaveKrediKartiOdemeLog $parameters
     *
     * @return \StructType\SaveKrediKartiOdemeLogResponse|bool
     */
    public function SaveKrediKartiOdemeLog(\StructType\SaveKrediKartiOdemeLog $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->SaveKrediKartiOdemeLog($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Returns the result.
     *
     * @see AbstractSoapClientBase::getResult()
     *
     * @return \StructType\SaveKrediKartiOdemeLogResponse|\StructType\SaveKrediKartiOdemeLogWithUygulamaResponse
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
