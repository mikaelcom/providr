<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Google ServiceType.
 */
class Google extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named GoogleLdapUpdateUser.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GoogleLdapUpdateUser $parameters
     *
     * @return \StructType\GoogleLdapUpdateUserResponse|bool
     */
    public function GoogleLdapUpdateUser(\StructType\GoogleLdapUpdateUser $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GoogleLdapUpdateUser($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GoogleAddPersonsList.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GoogleAddPersonsList $parameters
     *
     * @return \StructType\GoogleAddPersonsListResponse|bool
     */
    public function GoogleAddPersonsList(\StructType\GoogleAddPersonsList $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GoogleAddPersonsList($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GoogleOrgUnits.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GoogleOrgUnits $parameters
     *
     * @return \StructType\GoogleOrgUnitsResponse|bool
     */
    public function GoogleOrgUnits(\StructType\GoogleOrgUnits $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GoogleOrgUnits($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GoogleLdapDeleteUser.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GoogleLdapDeleteUser $parameters
     *
     * @return \StructType\GoogleLdapDeleteUserResponse|bool
     */
    public function GoogleLdapDeleteUser(\StructType\GoogleLdapDeleteUser $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GoogleLdapDeleteUser($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GoogleLdapAddUser.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GoogleLdapAddUser $parameters
     *
     * @return \StructType\GoogleLdapAddUserResponse|bool
     */
    public function GoogleLdapAddUser(\StructType\GoogleLdapAddUser $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GoogleLdapAddUser($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GoogleAccountUpdate.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\GoogleAccountUpdate $parameters
     *
     * @return \StructType\GoogleAccountUpdateResponse|bool
     */
    public function GoogleAccountUpdate(\StructType\GoogleAccountUpdate $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GoogleAccountUpdate($parameters));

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
     * @return \StructType\GoogleAccountUpdateResponse|\StructType\GoogleAddPersonsListResponse|\StructType\GoogleLdapAddUserResponse|\StructType\GoogleLdapDeleteUserResponse|\StructType\GoogleLdapUpdateUserResponse|\StructType\GoogleOrgUnitsResponse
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
