<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Org ServiceType.
 */
class Org extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named OrgUnitsAdd.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\OrgUnitsAdd $parameters
     *
     * @return \StructType\OrgUnitsAddResponse|bool
     */
    public function OrgUnitsAdd(\StructType\OrgUnitsAdd $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->OrgUnitsAdd($parameters));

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
     * @return \StructType\OrgUnitsAddResponse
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
