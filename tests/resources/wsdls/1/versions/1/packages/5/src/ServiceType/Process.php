<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Process ServiceType.
 */
class Process extends AbstractSoapClientBase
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
     * Method to call the operation originally named ProcessGeocode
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
     * @param \StructType\ProcessGeocode $parameters
     *
     * @return \StructType\ProcessGeocodeResponse|bool
     */
    public function ProcessGeocode(\StructType\ProcessGeocode $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->ProcessGeocode($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named ProcessReverseGeocode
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
     * @param \StructType\ProcessReverseGeocode $parameters
     *
     * @return \StructType\ProcessReverseGeocodeResponse|bool
     */
    public function ProcessReverseGeocode(\StructType\ProcessReverseGeocode $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->ProcessReverseGeocode($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named ProcessRadiusSearch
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
     * @param \StructType\ProcessRadiusSearch $parameters
     *
     * @return \StructType\ProcessRadiusSearchResponse|bool
     */
    public function ProcessRadiusSearch(\StructType\ProcessRadiusSearch $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->ProcessRadiusSearch($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named ProcessStates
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
     * @param \StructType\ProcessStates $parameters
     *
     * @return \StructType\ProcessStatesResponse|bool
     */
    public function ProcessStates(\StructType\ProcessStates $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->ProcessStates($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named ProcessMap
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
     * @param \StructType\ProcessMap $parameters
     *
     * @return \StructType\ProcessMapResponse|bool
     */
    public function ProcessMap(\StructType\ProcessMap $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->ProcessMap($parameters));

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
     * @return \StructType\ProcessGeocodeResponse|\StructType\ProcessMapResponse|\StructType\ProcessRadiusSearchResponse|\StructType\ProcessReverseGeocodeResponse|\StructType\ProcessStatesResponse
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
