<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Super ServiceType.
 */
class Super extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named SuperAdminChangePassword.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\SuperAdminChangePassword $parameters
     *
     * @return \StructType\SuperAdminChangePasswordResponse|bool
     */
    public function SuperAdminChangePassword(\StructType\SuperAdminChangePassword $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->SuperAdminChangePassword($parameters));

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
     * @return \StructType\SuperAdminChangePasswordResponse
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
