<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Add ServiceType.
 */
class Add extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named AddPersonOrgUnits.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\AddPersonOrgUnits $parameters
     *
     * @return \StructType\AddPersonOrgUnitsResponse|bool
     */
    public function AddPersonOrgUnits(\StructType\AddPersonOrgUnits $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->AddPersonOrgUnits($parameters));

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
     * @return \StructType\AddPersonOrgUnitsResponse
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
