<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for TCK ServiceType.
 */
class TCK extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named
     * TCKimlikNumarayaGorePersonelOgrenciGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\TCKimlikNumarayaGorePersonelOgrenciGetir $parameters
     *
     * @return \StructType\TCKimlikNumarayaGorePersonelOgrenciGetirResponse|bool
     */
    public function TCKimlikNumarayaGorePersonelOgrenciGetir(\StructType\TCKimlikNumarayaGorePersonelOgrenciGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->TCKimlikNumarayaGorePersonelOgrenciGetir($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named
     * TCKimlikNumarayaGorePersonelOgrenciGetirPinKodsuz.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\TCKimlikNumarayaGorePersonelOgrenciGetirPinKodsuz $parameters
     *
     * @return \StructType\TCKimlikNumarayaGorePersonelOgrenciGetirPinKodsuzResponse|bool
     */
    public function TCKimlikNumarayaGorePersonelOgrenciGetirPinKodsuz(\StructType\TCKimlikNumarayaGorePersonelOgrenciGetirPinKodsuz $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->TCKimlikNumarayaGorePersonelOgrenciGetirPinKodsuz($parameters));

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
     * @return \StructType\TCKimlikNumarayaGorePersonelOgrenciGetirPinKodsuzResponse|\StructType\TCKimlikNumarayaGorePersonelOgrenciGetirResponse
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
