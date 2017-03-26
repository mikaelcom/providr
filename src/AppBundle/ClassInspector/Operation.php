<?php

namespace AppBundle\ClassInspector;

use TokenReflection\ReflectionMethod;
use TokenReflection\ReflectionClass;
use TokenReflection\ReflectionAnnotation;

class Operation
{
    /**
     * @var ReflectionMethod $method
     */
    protected $method;
    public static $soapHeaders = array(
        'SOAPHeaderNames',
        'SOAPHeaderNamespaces',
        'SOAPHeaderTypes',
        'SOAPHeaders',
    );
    /**
     * @param ReflectionMethod $method
     */
    public function __construct(ReflectionMethod $method)
    {
        $this->method = $method;
    }
    /**
     * @return string
     */
    public function getName()
    {
        return $this->method->getName();
    }
    /**
     * @return ReflectionClass
     */
    public function getClass()
    {
        return $this->method->getDeclaringClass();
    }
    /**
     * @return SoapHeader[]
     */
    public function getSoapHeaders()
    {
        $soapHeaders = array();
        return $soapHeaders;
    }
    /**
     * @return string[]
     */
    public function getSoapHeadersDeclarations()
    {
        $declarations = array();
        $shortDescription = $this->method->getAnnotation(ReflectionAnnotation::SHORT_DESCRIPTION);
        if(!empty($shortDescription)) {
            $parts = explode("\n", $shortDescription);
            foreach($parts as $part) {
                if(stripos($part, 'SOAPHeader') !== false) {
                    $declarations[] = $part;
                }
            }
        }
        return $declarations;
    }
    /**
     * @return string[]
     */
    public function getParsedSoapHeadersDeclarations()
    {
        $parsed = array();
        $declarations = $this->getSoapHeadersDeclarations();
        foreach($declarations as $declaration) {
            foreach(self::$soapHeaders as $soapHeader) {
                if (stripos($declaration, sprintf('%s :', $soapHeader)) !== false || stripos($declaration, sprintf('%s:', $soapHeader)) !== false) {
                    // legacy issue https://github.com/WsdlToPhp/PackageGenerator/issues/81
                    $declaration = str_replace(sprintf('%s :', $soapHeader), sprintf('%s:', $soapHeader), $declaration);
                    $parts = array();
                    if(preg_match(sprintf('/^- %s: (.*)/', $soapHeader), $declaration, $parts)) {
                        $parsed[$soapHeader] = explode(', ', $parts[1]);
                    }
                }
            }

        }
        return $parsed;
    }
}
