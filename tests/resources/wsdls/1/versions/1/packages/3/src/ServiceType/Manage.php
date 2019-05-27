<?php

namespace Capture\ServiceType;

use SoapClient\SoapClientBase;

/**
 * This class stands for Manage ServiceType.
 *
 * @author WsdlToPhp <contact@wsdltophp.com>
 */
class Manage extends SoapClientBase
{
    /**
     * Method to call the operation originally named manageJob
     * Meta informations extracted from the WSDL
     * - documentation: This operation provides the managements of jobs, for example requesting the status of a job or pausing a job.
     *
     * @uses SoapClientBase::getSoapClient()
     * @uses SoapClientBase::setResult()
     * @uses SoapClientBase::getResult()
     * @uses SoapClientBase::saveLastError()
     *
     * @param \Capture\StructType\ManageJobRequestType $in
     *
     * @return \Capture\StructType\ManageJobResponseType|bool
     */
    public function manageJob(\Capture\StructType\ManageJobRequestType $in)
    {
        try {
            $this->setResult(self::getSoapClient()->manageJob($in));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named manageQueue
     * Meta informations extracted from the WSDL
     * - documentation: This operation provides the managements of the job queue, for example requesting the status of the queue or starting the queue.
     *
     * @uses SoapClientBase::getSoapClient()
     * @uses SoapClientBase::setResult()
     * @uses SoapClientBase::getResult()
     * @uses SoapClientBase::saveLastError()
     *
     * @param \Capture\StructType\ManageQueueRequestType $in
     *
     * @return \Capture\StructType\ManageQueueResponseType|bool
     */
    public function manageQueue(\Capture\StructType\ManageQueueRequestType $in)
    {
        try {
            $this->setResult(self::getSoapClient()->manageQueue($in));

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
     * @return \Capture\StructType\ManageJobResponseType|\Capture\StructType\ManageQueueResponseType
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
