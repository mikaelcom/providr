<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Konferans ServiceType.
 */
class Konferans extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named KonferansListesiGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\KonferansListesiGetir $parameters
     *
     * @return \StructType\KonferansListesiGetirResponse|bool
     */
    public function KonferansListesiGetir(\StructType\KonferansListesiGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->KonferansListesiGetir($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named KonferansRezervasyonYap.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\KonferansRezervasyonYap $parameters
     *
     * @return \StructType\KonferansRezervasyonYapResponse|bool
     */
    public function KonferansRezervasyonYap(\StructType\KonferansRezervasyonYap $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->KonferansRezervasyonYap($parameters));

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
     * @return \StructType\KonferansListesiGetirResponse|\StructType\KonferansRezervasyonYapResponse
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
