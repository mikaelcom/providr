<?php

namespace Capture\ServiceType;

use SoapClient\SoapClientBase;

/**
 * This class stands for Query ServiceType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Query extends SoapClientBase
{
    /**
     * Method to call the operation originally named queryJob
     * Meta informations extracted from the WSDL
     * - documentation: This operation allows to list submitted jobs and get summary status information for each job.
     *
     * @uses SoapClientBase::getSoapClient()
     * @uses SoapClientBase::setResult()
     * @uses SoapClientBase::getResult()
     * @uses SoapClientBase::saveLastError()
     *
     * @param \Capture\StructType\QueryJobRequestType $in
     *
     * @return \Capture\StructType\QueryJobResponseType|bool
     */
    public function queryJob(\Capture\StructType\QueryJobRequestType $in)
    {
        try {
            $this->setResult(self::getSoapClient()->queryJob($in));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Returns the result.
     *
     * @see SoapClientBase::getResult()
     *
     * @return \Capture\StructType\QueryJobResponseType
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
