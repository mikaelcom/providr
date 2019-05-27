<?php

namespace ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for Generate ServiceType.
 */
class Generate extends AbstractSoapClientBase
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
     * Method to call the operation originally named GenerateDriveTimePolygon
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
     * @param \StructType\GenerateDriveTimePolygon $parameters
     *
     * @return \StructType\GenerateDriveTimePolygonResponse|bool
     */
    public function GenerateDriveTimePolygon(\StructType\GenerateDriveTimePolygon $parameters)
    {
        try {
            $this->setResult(self::getSoapClient()->GenerateDriveTimePolygon($parameters));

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
     * @return \StructType\GenerateDriveTimePolygonResponse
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
