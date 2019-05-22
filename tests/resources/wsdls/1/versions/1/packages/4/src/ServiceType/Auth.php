<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Auth ServiceType.
 */
class Auth extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named AuthMobilApp.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\AuthMobilApp $parameters
     *
     * @return \StructType\AuthMobilAppResponse|bool
     */
    public function AuthMobilApp(\StructType\AuthMobilApp $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->AuthMobilApp($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named AuthCheck.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\AuthCheck $parameters
     *
     * @return \StructType\AuthCheckResponse|bool
     */
    public function AuthCheck(\StructType\AuthCheck $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->AuthCheck($parameters));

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
     * @return \StructType\AuthCheckResponse|\StructType\AuthMobilAppResponse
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
