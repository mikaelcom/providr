<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Eposta ServiceType.
 */
class Eposta extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named EpostaDigerListele.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\EpostaDigerListele $parameters
     *
     * @return \StructType\EpostaDigerListeleResponse|bool
     */
    public function EpostaDigerListele(\StructType\EpostaDigerListele $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->EpostaDigerListele($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named EpostaAdresiKontrol.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\EpostaAdresiKontrol $parameters
     *
     * @return \StructType\EpostaAdresiKontrolResponse|bool
     */
    public function EpostaAdresiKontrol(\StructType\EpostaAdresiKontrol $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->EpostaAdresiKontrol($parameters));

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
     * @return \StructType\EpostaAdresiKontrolResponse|\StructType\EpostaDigerListeleResponse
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
