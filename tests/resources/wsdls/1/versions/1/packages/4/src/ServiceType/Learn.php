<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Learn ServiceType.
 */
class Learn extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named LearnMailAddress.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\LearnMailAddress $parameters
     *
     * @return \StructType\LearnMailAddressResponse|bool
     */
    public function LearnMailAddress(\StructType\LearnMailAddress $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->LearnMailAddress($parameters));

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
     * @return \StructType\LearnMailAddressResponse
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
