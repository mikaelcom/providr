<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Set ServiceType.
 */
class Set extends AbstractSoapClientBase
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
     * Method to call the operation originally named SetAvoidFavor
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
     * @param \StructType\SetAvoidFavor $parameters
     *
     * @return \StructType\SetAvoidFavorResponse|bool
     */
    public function SetAvoidFavor(\StructType\SetAvoidFavor $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->SetAvoidFavor($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named SetCustomPlaces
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
     * @param \StructType\SetCustomPlaces $parameters
     *
     * @return \StructType\SetCustomPlacesResponse|bool
     */
    public function SetCustomPlaces(\StructType\SetCustomPlaces $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->SetCustomPlaces($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named SetRoadSpeeds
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
     * @param \StructType\SetRoadSpeeds $parameters
     *
     * @return \StructType\SetRoadSpeedsResponse|bool
     */
    public function SetRoadSpeeds(\StructType\SetRoadSpeeds $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->SetRoadSpeeds($parameters));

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
     * @return \StructType\SetAvoidFavorResponse|\StructType\SetCustomPlacesResponse|\StructType\SetRoadSpeedsResponse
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
