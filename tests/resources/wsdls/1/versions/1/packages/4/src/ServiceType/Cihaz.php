<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Cihaz ServiceType.
 */
class Cihaz extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named CihazLoglariKayit.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\CihazLoglariKayit $parameters
     *
     * @return \StructType\CihazLoglariKayitResponse|bool
     */
    public function CihazLoglariKayit(\StructType\CihazLoglariKayit $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->CihazLoglariKayit($parameters));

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
     * @return \StructType\CihazLoglariKayitResponse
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
