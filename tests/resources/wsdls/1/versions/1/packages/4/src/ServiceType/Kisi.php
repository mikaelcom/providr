<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Kisi ServiceType.
 */
class Kisi extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named KisiBilgileriGetir.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\KisiBilgileriGetir $parameters
     *
     * @return \StructType\KisiBilgileriGetirResponse|bool
     */
    public function KisiBilgileriGetir(\StructType\KisiBilgileriGetir $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->KisiBilgileriGetir($parameters));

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
     * @return \StructType\KisiBilgileriGetirResponse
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
