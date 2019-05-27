<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Tenis ServiceType.
 */
class Tenis extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named TenisKortuListesiGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\TenisKortuListesiGetir $parameters
     *
     * @return \StructType\TenisKortuListesiGetirResponse|bool
     */
    public function TenisKortuListesiGetir(\StructType\TenisKortuListesiGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->TenisKortuListesiGetir($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named TenisKortuRezervasyonListesiGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\TenisKortuRezervasyonListesiGetir $parameters
     *
     * @return \StructType\TenisKortuRezervasyonListesiGetirResponse|bool
     */
    public function TenisKortuRezervasyonListesiGetir(\StructType\TenisKortuRezervasyonListesiGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->TenisKortuRezervasyonListesiGetir($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named TenisKortuRezervasyonYap.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\TenisKortuRezervasyonYap $parameters
     *
     * @return \StructType\TenisKortuRezervasyonYapResponse|bool
     */
    public function TenisKortuRezervasyonYap(\StructType\TenisKortuRezervasyonYap $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->TenisKortuRezervasyonYap($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named TenisKortuRezervasyonDetayGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\TenisKortuRezervasyonDetayGetir $parameters
     *
     * @return \StructType\TenisKortuRezervasyonDetayGetirResponse|bool
     */
    public function TenisKortuRezervasyonDetayGetir(\StructType\TenisKortuRezervasyonDetayGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->TenisKortuRezervasyonDetayGetir($parameters));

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
     * @return \StructType\TenisKortuListesiGetirResponse|\StructType\TenisKortuRezervasyonDetayGetirResponse|\StructType\TenisKortuRezervasyonListesiGetirResponse|\StructType\TenisKortuRezervasyonYapResponse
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
