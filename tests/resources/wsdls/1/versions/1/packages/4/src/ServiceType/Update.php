<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Update ServiceType.
 */
class Update extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named UpdateKrediKartiOdemeLog.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\UpdateKrediKartiOdemeLog $parameters
     *
     * @return \StructType\UpdateKrediKartiOdemeLogResponse|bool
     */
    public function UpdateKrediKartiOdemeLog(\StructType\UpdateKrediKartiOdemeLog $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->UpdateKrediKartiOdemeLog($parameters));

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
     * @return \StructType\UpdateKrediKartiOdemeLogResponse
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
