<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Kredi ServiceType.
 */
class Kredi extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named
     * KrediKartiOdemeTransactionIsSuccess.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\KrediKartiOdemeTransactionIsSuccess $parameters
     *
     * @return \StructType\KrediKartiOdemeTransactionIsSuccessResponse|bool
     */
    public function KrediKartiOdemeTransactionIsSuccess(\StructType\KrediKartiOdemeTransactionIsSuccess $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->KrediKartiOdemeTransactionIsSuccess($parameters));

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
     * @return \StructType\KrediKartiOdemeTransactionIsSuccessResponse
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
