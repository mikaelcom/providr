<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Hali ServiceType.
 */
class Hali extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named HaliSahaListesiGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\HaliSahaListesiGetir $parameters
     *
     * @return \StructType\HaliSahaListesiGetirResponse|bool
     */
    public function HaliSahaListesiGetir(\StructType\HaliSahaListesiGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->HaliSahaListesiGetir($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named HaliSahaRezervasyonListesiGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\HaliSahaRezervasyonListesiGetir $parameters
     *
     * @return \StructType\HaliSahaRezervasyonListesiGetirResponse|bool
     */
    public function HaliSahaRezervasyonListesiGetir(\StructType\HaliSahaRezervasyonListesiGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->HaliSahaRezervasyonListesiGetir($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named HaliSahaFiyatHesapla.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\HaliSahaFiyatHesapla $parameters
     *
     * @return \StructType\HaliSahaFiyatHesaplaResponse|bool
     */
    public function HaliSahaFiyatHesapla(\StructType\HaliSahaFiyatHesapla $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->HaliSahaFiyatHesapla($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named HaliSahaRezervasyonYap.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\HaliSahaRezervasyonYap $parameters
     *
     * @return \StructType\HaliSahaRezervasyonYapResponse|bool
     */
    public function HaliSahaRezervasyonYap(\StructType\HaliSahaRezervasyonYap $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->HaliSahaRezervasyonYap($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named HaliSahaRezervasyonDetayGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\HaliSahaRezervasyonDetayGetir $parameters
     *
     * @return \StructType\HaliSahaRezervasyonDetayGetirResponse|bool
     */
    public function HaliSahaRezervasyonDetayGetir(\StructType\HaliSahaRezervasyonDetayGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->HaliSahaRezervasyonDetayGetir($parameters));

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
     * @return \StructType\HaliSahaFiyatHesaplaResponse|\StructType\HaliSahaListesiGetirResponse|\StructType\HaliSahaRezervasyonDetayGetirResponse|\StructType\HaliSahaRezervasyonListesiGetirResponse|\StructType\HaliSahaRezervasyonYapResponse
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
