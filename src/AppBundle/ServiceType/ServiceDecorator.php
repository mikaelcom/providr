<?php

namespace AppBundle\ServiceType;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;

class ServiceDecorator
{
    /**
     * @var AbstractSoapClientBase $service
     */
    protected $service;
    /**
     * Called method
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
     * @param string $methodName
     * @param mixed[] $arguments
     * @throws \InvalidArgumentException
     * @return \SoapClient\NULL|mixed
     */
    public function __call($methodName, $arguments)
    {
        $result = null;
        $reflectionClass = new \ReflectionClass($this->service);
        if ($reflectionClass->hasMethod($methodName)) {
            if ($reflectionClass->getMethod($methodName)->getDeclaringClass()->getName() === $reflectionClass->getName() && $methodName !== 'getResult' && stripos($methodName, 'setSoapHeader') === false) {
                $this->requestMethod= sprintf('%s::%s', get_class($this->service), $methodName);
            }
            $result = call_user_func_array(array(
                $this->service,
                $methodName
            ), $arguments);
        } else {
            throw new \InvalidArgumentException(sprintf('Method %s does not exist in %s', $methodName, $reflectionClass->getName()));
        }
        return $result;
    }
    /**
     * @return SoapFault
     */
    public function getError()
    {
        /** @var \SoapFault $error */
        $error = $this->service->getLastErrorForMethod($this->requestMethod);
        if(isset($error->xdebug_message)) {
            unset($error->xdebug_message);
        }
        return $error;
    }
}
