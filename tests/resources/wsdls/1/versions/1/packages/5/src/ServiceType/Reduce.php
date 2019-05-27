<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Reduce ServiceType.
 */
class Reduce extends AbstractSoapClientBase
{
    /**
     * Sets the AuthHeader SoapHeader param.
     *
     * @uses AbstractSoapClientBase::setSoapHeader()
     *
     * @param \StructType\AuthHeader $authHeader
     * @param string                 $nameSpace
     * @param bool                   $mustUnderstand
     * @param string                 $actor
     *
     * @return bool
     */
    public function setSoapHeaderAuthHeader(\StructType\AuthHeader $authHeader, $nameSpace = 'http://pcmiler.alk.com/APIs/v1.0', $mustUnderstand = false, $actor = null)
    {
        return $this->setSoapHeader($nameSpace, 'AuthHeader', $authHeader, $mustUnderstand, $actor);
    }

    /**
     * Method to call the operation originally named ReduceTrip
     * Meta informations extracted from the WSDL
     * - SOAPHeaderNames : AuthHeader
     * - SOAPHeaderNamespaces : http://pcmiler.alk.com/APIs/v1.0
     * - SOAPHeaderTypes : \StructType\AuthHeader
     * - SOAPHeaders : required.
     *
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::getResult()
     * @uses AbstractSoapClientBase::saveLastError()
     *
     * @param \StructType\ReduceTrip $parameters
     *
     * @return \StructType\ReduceTripResponse|bool
     */
    public function ReduceTrip(\StructType\ReduceTrip $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->ReduceTrip($parameters));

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
     * @return \StructType\ReduceTripResponse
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
