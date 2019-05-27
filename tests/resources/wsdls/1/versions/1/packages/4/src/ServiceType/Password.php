<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Password ServiceType.
 */
class Password extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named PasswordRecovery.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\PasswordRecovery $parameters
     *
     * @return \StructType\PasswordRecoveryResponse|bool
     */
    public function PasswordRecovery(\StructType\PasswordRecovery $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->PasswordRecovery($parameters));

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
     * @return \StructType\PasswordRecoveryResponse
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
