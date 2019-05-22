<?php

namespace App\ClassInspector;

use ReflectionMethod;
use ReflectionParameter;

class Operation extends AbstractInspectorAware
{
    /**
     * @var ReflectionMethod
     */
    protected $method;
    /**
     * @var Parameter[]
     */
    protected $parameters;
    /**
     * @var SoapHeader[]
     */
    protected $soapHeaders;
    const SOAP_HEADER_NAMES = 'SOAPHeaderNames';
    const SOAP_HEADER_NAMESPACES = 'SOAPHeaderNamespaces';
    const SOAP_HEADER_TYPES = 'SOAPHeaderTypes';
    const SOAP_HEADERS = 'SOAPHeaders';
    /**
     * @var string[]
     */
    public static $soapHeadersTags = [
        self::SOAP_HEADER_NAMES,
        self::SOAP_HEADER_NAMESPACES,
        self::SOAP_HEADER_TYPES,
        self::SOAP_HEADERS,
    ];

    /**
     * Inspector $inspector.
     *
     * @param Inspector        $inspector
     * @param ReflectionMethod $method
     */
    public function __construct(Inspector $inspector, ReflectionMethod $method)
    {
        parent::__construct($inspector);
        $this->method = $method;
    }

    /**
     * @return ReflectionMethod
     */
    public function getReflection()
    {
        return $this->method;
    }

    /**
     * @return string
     */
    public function getName()
    {
        return $this->method->getName();
    }

    /**
     * @return \ReflectionClass
     */
    public function getClass()
    {
        return $this->method->getDeclaringClass();
    }

    /**
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function getFileName()
    {
        return str_replace(realpath($this->inspector->getBasePath()), '', realpath($this->method->getFileName()));
    }

    /**
     * @return string[]
     *
     * @throws \ReflectionException
     */
    public function getSoapHeadersDeclarations()
    {
        $declarations = [];
        $shortDescription = $this->getAnnotation($this->method);
        if (!empty($shortDescription)) {
            $parts = explode("\n", $shortDescription);
            foreach ($parts as $part) {
                if (false !== stripos($part, 'SOAPHeader')) {
                    $declarations[] = $part;
                }
            }
        }

        return $declarations;
    }

    /**
     * @return string[]
     *
     * @throws \ReflectionException
     */
    public function getParsedSoapHeadersDeclarations()
    {
        $parsed = [];
        $declarations = $this->getSoapHeadersDeclarations();
        foreach ($declarations as $declaration) {
            foreach (self::$soapHeadersTags as $soapHeader) {
                if (false !== stripos($declaration, sprintf('%s :', $soapHeader)) || false !== stripos($declaration, sprintf('%s:', $soapHeader))) {
                    // legacy issue https://github.com/WsdlToPhp/PackageGenerator/issues/81
                    $declaration = trim(str_replace(sprintf('%s :', $soapHeader), sprintf('%s:', $soapHeader), $declaration));
                    $parts = [];
                    if (preg_match(sprintf('/^\* - %s: (.*)/', $soapHeader), $declaration, $parts)) {
                        $parsed[$soapHeader] = explode(', ', $parts[1]);
                    }
                }
            }
        }

        return $parsed;
    }

    /**
     * @return SoapHeader[]
     *
     * @throws \ReflectionException
     */
    public function getSoapHeaders()
    {
        if (!isset($this->soapHeaders)) {
            $soapHeaders = [];
            $parsedSoapHeaders = $this->getParsedSoapHeadersDeclarations();
            if (array_key_exists(self::SOAP_HEADER_NAMES, $parsedSoapHeaders)) {
                foreach ($parsedSoapHeaders[self::SOAP_HEADER_NAMES] as $index => $parsedSoapHeaderName) {
                    $namespace = array_key_exists($index, $parsedSoapHeaders[self::SOAP_HEADER_NAMESPACES]) ? $parsedSoapHeaders[self::SOAP_HEADER_NAMESPACES][$index] : '';
                    $type = array_key_exists($index, $parsedSoapHeaders[self::SOAP_HEADER_TYPES]) ? $parsedSoapHeaders[self::SOAP_HEADER_TYPES][$index] : '';
                    $required = array_key_exists($index, $parsedSoapHeaders[self::SOAP_HEADERS]) ? 'required' === $parsedSoapHeaders[self::SOAP_HEADERS][$index] : false;
                    $soapHeaders[] = new SoapHeader($this->inspector, $parsedSoapHeaderName, $namespace, $type, $required);
                }
            }
            $this->soapHeaders = $soapHeaders;
        }

        return $this->soapHeaders;
    }

    /**
     * @return Parameter[]
     */
    public function getParameters()
    {
        if (!isset($this->parameters)) {
            $parameters = [];
            /** @var ReflectionParameter $parameter */
            foreach ($this->method->getParameters() as $parameter) {
                $parameters[$parameter->getName()] = new Parameter($this->inspector, $this, $parameter);
            }
            $this->parameters = $parameters;
        }

        return $this->parameters;
    }
}
