<?php

namespace AppBundle\ClassInspector;

use AppBundle\Generator\Options;
use AppBundle\Entity\WsdlPackage;
use AppBundle\File\WsdlPackageContainerAwareFile;
use AppBundle\File\SplFileInfo;

class Inspector
{
    /**
     * @var WsdlPackageContainerAwareFile $packageFile
     */
    protected $packageFile;
    /**
     * @var Operation[]
     */
    protected $operations;
    /**
     * @var \ReflectionClass[]
     */
    protected $classes;
    /**
     * @param WsdlPackageContainerAwareFile $packageFile
     */
    public function __construct(WsdlPackageContainerAwareFile $packageFile = null)
    {
        $this->packageFile = $packageFile;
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
     * @return WsdlPackageContainerAwareFile
     */
    public function getWsdlPackageFile()
    {
        return $this->packageFile;
    }
    /**
     * @return \ReflectionClass[]
     */
    public function getServiceClasses()
    {
        return $this->getClasses(Options::SERVICES_FOLDER);
    }
    /**
     * @return Operation[]
     */
    public function getServicesOperations($orderOperations = true, $includeSoapHeaders = false)
    {
        if (!isset($this->operations)) {
            $this->operations = [];
        }
        if (!isset($this->operations[$orderOperations])) {
            $this->operations[$orderOperations] = [];
        }
        if (!isset($this->operations[$orderOperations][$includeSoapHeaders])) {
            $operations = [];
            foreach ($this->getServiceClasses() as $class) {
                /** @var \ReflectionMethod $method */
                foreach ($class->getMethods() as $method) {
                    if ($method->getDeclaringClass()->getName() === $class->getName() && $method->getName() !== '__toString' && $method->getName() !== 'getResult' && ($includeSoapHeaders || substr($method->getName(), 0, strlen('setSoapHeader')) !== 'setSoapHeader')) {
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
            $this->operations[$orderOperations][$includeSoapHeaders] = $operations;
        }
        return $this->operations[$orderOperations][$includeSoapHeaders];
    }
    /**
     * @param string $operationName
     * @return Operation
     */
    public function getServicesOperation($operationName)
    {
        $operations = $this->getServicesOperations(false, strpos($operationName, 'setSoapHeader') !== false);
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
     * @return \ReflectionClass[]
     */
    public function getStructClasses()
    {
        return $this->getClasses(Options::STRUCTS_FOLDER);
    }
    /**
     * @param string $namespacedName
     * @return \ReflectionClass
     */
    public function getStructClass($namespacedName)
    {
        return $this->getClass(Options::STRUCTS_FOLDER, $namespacedName);
    }
    /**
     * @return \ReflectionClass[]
     */
    public function getArrayClasses()
    {
        return $this->getClasses(Options::ARRAYS_FOLDER);
    }
    /**
     * @param string $namespacedName
     * @return \ReflectionClass
     */
    public function getArrayClass($namespacedName)
    {
        return $this->getClass(Options::ARRAYS_FOLDER, $namespacedName);
    }
    /**
     * @return \ReflectionClass[]
     */
    public function getEnumClasses()
    {
        return $this->getClasses(Options::ENUMS_FOLDER);
    }
    /**
     * @param string $namespacedName
     * @return \ReflectionClass
     */
    public function getEnumClass($namespacedName)
    {
        return $this->getClass(Options::ENUMS_FOLDER, $namespacedName);
    }
    /**
     * @return string
     */
    public function getBasePath()
    {
        return sprintf('%s/', $this->packageFile->getPackageDir());
    }
    /**
     * @param string $path
     * @param array $filters
     * @return \ReflectionClass[]
     */
    protected function getClasses($path)
    {
        if (!isset($this->classes)) {
            $this->classes = [];
        }
        if (!isset($this->classes[$path])) {
            $this->packageFile->loadVendorAutoloadFile();
            $pathValue = $this->packageFile->getPackage()->getOptionValue($path);
            $namespaceValue = trim($this->packageFile->getPackage()->getOptionValue(Options::NAMESPACE_PREFIX), '\\');
            $classes = [];
            /** @var SplFileInfo[] $files */
            $files = $this->packageFile->getFiles('src/' . $this->packageFile->getPackage()->getOptionValue($path));
            /** @var SplFileInfo $file */
            foreach ($files as $file) {
                $class = new \ReflectionClass(implode('\\', [
                    $namespaceValue,
                    $pathValue,
                    str_replace('.php', '', $file->getFilename()), // getBaseName is empty for unicode names!!
                ]));
                $classes['\\' . ltrim($class->getName(), '\\')] = $class;
            }
            $this->classes[$path] = $classes;
        }
        return $this->classes[$path];
    }
    /**
     * @param string $path
     * @param string $className
     * @return \ReflectionClass
     */
    protected function getClass($path, $className)
    {
        $classes = $this->getClasses($path);
        $className = '\\' . ltrim($className, '\\');
        return array_key_exists($className, $classes) ? $classes[$className] : null;
    }
}
