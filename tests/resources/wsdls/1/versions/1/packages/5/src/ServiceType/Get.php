<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Get ServiceType.
 */
class Get extends AbstractSoapClientBase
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
     * Method to call the operation originally named GetAvoidFavor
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
     * @param \StructType\GetAvoidFavor $parameters
     *
     * @return \StructType\GetAvoidFavorResponse|bool
     */
    public function GetAvoidFavor(\StructType\GetAvoidFavor $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetAvoidFavor($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetCustomPlaces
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
     * @param \StructType\GetCustomPlaces $parameters
     *
     * @return \StructType\GetCustomPlacesResponse|bool
     */
    public function GetCustomPlaces(\StructType\GetCustomPlaces $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetCustomPlaces($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetRoadSpeeds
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
     * @param \StructType\GetRoadSpeeds $parameters
     *
     * @return \StructType\GetRoadSpeedsResponse|bool
     */
    public function GetRoadSpeeds(\StructType\GetRoadSpeeds $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetRoadSpeeds($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetETAOutOfRouteReport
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
     * @param \StructType\GetETAOutOfRouteReport $parameters
     *
     * @return \StructType\GetETAOutOfRouteReportResponse|bool
     */
    public function GetETAOutOfRouteReport(\StructType\GetETAOutOfRouteReport $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetETAOutOfRouteReport($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetReports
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
     * @param \StructType\GetReports $parameters
     *
     * @return \StructType\GetReportsResponse|bool
     */
    public function GetReports(\StructType\GetReports $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetReports($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetReportsLegacy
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
     * @param \StructType\GetReportsLegacy $parameters
     *
     * @return \StructType\GetReportsLegacyResponse|bool
     */
    public function GetReportsLegacy(\StructType\GetReportsLegacy $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetReportsLegacy($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetPoisAlongRoute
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
     * @param \StructType\GetPoisAlongRoute $parameters
     *
     * @return \StructType\GetPoisAlongRouteResponse|bool
     */
    public function GetPoisAlongRoute(\StructType\GetPoisAlongRoute $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetPoisAlongRoute($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetAvoidFavorSets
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
     * @param \StructType\GetAvoidFavorSets $parameters
     *
     * @return \StructType\GetAvoidFavorSetsResponse|bool
     */
    public function GetAvoidFavorSets(\StructType\GetAvoidFavorSets $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetAvoidFavorSets($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetWeatherAlerts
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
     * @param \StructType\GetWeatherAlerts $parameters
     *
     * @return \StructType\GetWeatherAlertsResponse|bool
     */
    public function GetWeatherAlerts(\StructType\GetWeatherAlerts $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetWeatherAlerts($parameters));

            return $this->getResult();
        } catch (\SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);

            return false;
        }
    }

    /**
     * Method to call the operation originally named GetRouteMatrix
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
     * @param \StructType\GetRouteMatrix $parameters
     *
     * @return \StructType\GetRouteMatrixResponse|bool
     */
    public function GetRouteMatrix(\StructType\GetRouteMatrix $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GetRouteMatrix($parameters));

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
     * @return \StructType\GetAvoidFavorResponse|\StructType\GetAvoidFavorSetsResponse|\StructType\GetCustomPlacesResponse|\StructType\GetETAOutOfRouteReportResponse|\StructType\GetPoisAlongRouteResponse|\StructType\GetReportsLegacyResponse|\StructType\GetReportsResponse|\StructType\GetRoadSpeedsResponse|\StructType\GetRouteMatrixResponse|\StructType\GetWeatherAlertsResponse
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
