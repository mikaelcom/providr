<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Create ServiceType.
 */
class Create extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named CreateLoginRequest.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\CreateLoginRequest $parameters
     *
     * @return \StructType\CreateLoginRequestResponse|bool
     */
    public function CreateLoginRequest(\StructType\CreateLoginRequest $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->CreateLoginRequest($parameters));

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
     * @return \StructType\CreateLoginRequestResponse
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
