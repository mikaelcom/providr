<?php

namespace AppBundle\ClassInspector;

use AppBundle\Generator\Options;
use TokenReflection\Broker;
use TokenReflection\Broker\Backend\Memory;
use TokenReflection\Exception\BrokerException;
use TokenReflection\ReflectionClass;
use TokenReflection\ReflectionMethod;
use AppBundle\Entity\WsdlPackage;
use AppBundle\File\WsdlPackageContainerAwareFile;

class Inspector
{
    /**
     * @var WsdlPackageContainerAwareFile $packageFile
     */
    protected $packageFile;
    /**
     * @var Broker $broker
     */
    protected $broker;
    /**
     * @var Operation[]
     */
    protected $operations;
    /**
     * @param WsdlPackageContainerAwareFile $packageFile
     */
    public function __construct(WsdlPackageContainerAwareFile $packageFile = null)
    {
        $this->packageFile = $packageFile;
        $this->broker = new Broker(new Memory());
    }
    /**
     * @param WsdlPackage $wsdlPackage
     * @return Inspector
     */
    public function setWsdlPackage(WsdlPackage $wsdlPackage)
    {
        $this->packageFile->setPackage($wsdlPackage);
        return $this;
    }
    /**
     * @return string
     */
    public function getServiceClassesPath()
    {
        return $this->getClassesPath(Options::SERVICES_FOLDER);
    }
    /**
     * @return ReflectionClass[]
     */
    public function getServiceClasses()
    {
        return $this->getClasses($this->getServiceClassesPath());
    }
    /**
     * @return Operation[]
     */
    public function getServicesOperations($orderOperations = true)
    {
        if (!isset($this->operations)) {
            $this->operations = [];
        }
        if (!isset($this->operations[$orderOperations])) {
            $operations = [];
            foreach ($this->getServiceClasses() as $class) {
                /** @var ReflectionMethod $method */
                foreach ($class->getMethods() as $method) {
                    if ($method->getName() !== '__toString' && $method->getName() !== 'getResult' && substr($method->getName(), 0, strlen('setSoapHeader')) !== 'setSoapHeader') {
                        $operations[$method->getName()] = new Operation($this, $method);
                    }
                }
            }
            if (true === $orderOperations) {
                uasort($operations, function (Operation $operationA, Operation $operationB) {
                    if ($operationB->getName() === $operationA->getName()) {
                        return 0;
                    }
                    return strnatcmp($operationA->getName(), $operationB->getName());
                });
            }
            $this->operations[$orderOperations] = $operations;
        }
        return $this->operations[$orderOperations];
    }
    /**
     * @param string $operationName
     * @return Operation
     */
    public function getServicesOperation($operationName)
    {
        $operations = $this->getServicesOperations(false);
        return array_key_exists($operationName, $operations) ? $operations[$operationName] : null;
    }
    /**
     * @param string $operationName
     * @return SoapHeader[]
     */
    public function getServicesOperationSoapHeaders($operationName)
    {
        $soapHeaders = [];
        $operation = $this->getServicesOperation($operationName);
        if ($operation instanceof Operation) {
            $soapHeaders = $operation->getSoapHeaders();
        }
        return $soapHeaders;
    }
    /**
     * @param string $operationName
     * @return Parameter[]
     */
    public function getServicesOperationParameters($operationName)
    {
        $parameters = [];
        $operation = $this->getServicesOperation($operationName);
        if ($operation instanceof Operation) {
            $parameters = $operation->getParameters();
        }
        return $parameters;
    }
    /**
     * @return string
     */
    public function getStructClassesPath()
    {
        return $this->getClassesPath(Options::STRUCTS_FOLDER);
    }
    /**
     * @return ReflectionClass[]
     */
    public function getStructClasses()
    {
        return $this->getClasses($this->getStructClassesPath());
    }
    /**
     * @param string $namespacedName
     * @return ReflectionClass
     */
    public function getStructClass($namespacedName)
    {
        return $this->getClass($this->getStructClassesPath(), $namespacedName);
    }
    /**
     * @return string
     */
    public function getArrayClassesPath()
    {
        return $this->getClassesPath(Options::ARRAYS_FOLDER);
    }
    /**
     * @return ReflectionClass[]
     */
    public function getArrayClasses()
    {
        return $this->getClasses($this->getArrayClassesPath());
    }
    /**
     * @param string $namespacedName
     * @return ReflectionClass
     */
    public function getArrayClass($namespacedName)
    {
        return $this->getClass($this->getArrayClassesPath(), $namespacedName);
    }
    /**
     * @return string
     */
    public function getEnumClassesPath()
    {
        return $this->getClassesPath(Options::ENUMS_FOLDER);
    }
    /**
     * @return ReflectionClass[]
     */
    public function getEnumClasses()
    {
        return $this->getClasses($this->getEnumClassesPath());
    }
    /**
     * @param string $namespacedName
     * @return ReflectionClass
     */
    public function getEnumClass($namespacedName)
    {
        return $this->getClass($this->getEnumClassesPath(), $namespacedName);
    }
    /**
     * @return string
     */
    public function getBasePath()
    {
        return sprintf('%s/', $this->packageFile->getPackageDir());
    }
    /**
     * @param string $type
     * @return string
     */
    protected function getClassesPath($type)
    {
        return sprintf('%s/src/%s/', $this->packageFile->getPackageDir(), $this->packageFile->getPackage()->getOptionValue($type));
    }
    /**
     * @throws BrokerException If the given directory does not exist.
     * @throws BrokerException If the given directory could not be processed.
     * @param string $path
     * @param array $filters
     * @return ReflectionClass[]
     */
    protected function getClasses($path)
    {
        if (is_dir($path)) {
            $this->broker->processDirectory($path);
            return $this->broker->getClasses();
        }
        return [];
    }
    /**
     * @throws BrokerException If the given directory does not exist.
     * @throws BrokerException If the given directory could not be processed.
     * @param string $path
     * @param string $className
     * @return ReflectionClass[]
     */
    protected function getClass($path, $className)
    {
        if (is_dir($path)) {
            $this->broker->processDirectory($path);
            return $this->broker->getClass($className);
        }
        return [];
    }
}
