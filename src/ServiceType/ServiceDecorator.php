<?php

namespace App\ServiceType;

use DOMDocument;
use InvalidArgumentException;
use ReflectionClass;
use SoapFault;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;

class ServiceDecorator
{
    /**
     * @var AbstractSoapClientBase
     */
    protected $service;
    /**
     * Called method.
     *
     * @var string
     */
    protected $requestMethod;

    /**
     * @param AbstractSoapClientBase $service
     */
    public function __construct(AbstractSoapClientBase $service)
    {
        $this->service = $service;
    }

    /**
     * @param string  $methodName
     * @param mixed[] $arguments
     *
     * @return mixed|null
     *
     * @throws \ReflectionException
     */
    public function __call($methodName, $arguments)
    {
        $result = null;
        $reflectionClass = new ReflectionClass($this->service);
        if ($reflectionClass->hasMethod($methodName)) {
            if ($reflectionClass->getMethod($methodName)->getDeclaringClass()->getName() === $reflectionClass->getName() && 'getResult' !== $methodName && false === stripos($methodName, 'setSoapHeader')) {
                $this->requestMethod = sprintf('%s::%s', get_class($this->service), $methodName);
            }
            $result = call_user_func_array([
                $this->service,
                $methodName,
            ], $arguments);
        } else {
            throw new InvalidArgumentException(sprintf('Method %s does not exist in %s', $methodName, $reflectionClass->getName()));
        }

        return $result;
    }

    /**
     * @return SoapFault
     */
    public function getError()
    {
        /** @var SoapFault $error */
        $error = $this->service->getLastErrorForMethod($this->requestMethod);
        if (isset($error->xdebug_message)) {
            unset($error->xdebug_message);
        }

        return $error;
    }

    /**
     * @param bool $asDomDocument
     *
     * @return mixed
     */
    public function getLastResponse($asDomDocument = false)
    {
        return $this->getLast(__FUNCTION__, $asDomDocument);
    }

    /**
     * @param bool $asDomDocument
     *
     * @return mixed
     */
    public function getLastRequest($asDomDocument = false)
    {
        return $this->getLast(__FUNCTION__, $asDomDocument);
    }

    /**
     * Catch exception on invalid XML.
     *
     * @param string $method
     * @param bool   $asDomDocument
     *
     * @return mixed
     */
    protected function getLast($method, $asDomDocument = false)
    {
        $formatedXml = '';
        try {
            $formatedXml = call_user_func_array([
                $this->service,
                $method,
            ], [$asDomDocument]);
        } catch (InvalidArgumentException $e) {
            $domException = new DOMDocument();
            $domException->formatOutput = true;
            $domException->appendChild($domException->createElement('Exception', $e->getMessage()));
            $formatedXml = $domException->saveXML();
        }

        return $formatedXml;
    }
}
