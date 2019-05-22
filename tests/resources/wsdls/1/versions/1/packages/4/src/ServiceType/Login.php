<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Login ServiceType.
 */
class Login extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named LoginWithMail.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\LoginWithMail $parameters
     *
     * @return \StructType\LoginWithMailResponse|bool
     */
    public function LoginWithMail(\StructType\LoginWithMail $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->LoginWithMail($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named LoginWithRbis.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\LoginWithRbis $parameters
     *
     * @return \StructType\LoginWithRbisResponse|bool
     */
    public function LoginWithRbis(\StructType\LoginWithRbis $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->LoginWithRbis($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named LoginWithMailPassword.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\LoginWithMailPassword $parameters
     *
     * @return \StructType\LoginWithMailPasswordResponse|bool
     */
    public function LoginWithMailPassword(\StructType\LoginWithMailPassword $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->LoginWithMailPassword($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named Login.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\Login $parameters
     *
     * @return \StructType\LoginResponse|bool
     */
    public function Login(\StructType\Login $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->Login($parameters));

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
     * @return \StructType\LoginResponse|\StructType\LoginWithMailPasswordResponse|\StructType\LoginWithMailResponse|\StructType\LoginWithRbisResponse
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
