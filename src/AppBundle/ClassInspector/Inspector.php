<?php

namespace AppBundle\ClassInspector;

use AppBundle\File\WsdlPackageFile;
use AppBundle\Generator\Options;
use TokenReflection\Broker;
use TokenReflection\Broker\Backend\Memory;
use TokenReflection\Exception\BrokerException;
use TokenReflection\ReflectionClass;
use TokenReflection\ReflectionMethod;

class Inspector
{
    /**
     * @var WsdlPackageFile $packageFile
     */
    protected $packageFile;
    /**
     * @var Broker $broker
     */
    protected $broker;
    /**
     * @param WsdlPackageFile $packageFile
     */
    public function __construct(WsdlPackageFile $packageFile)
    {
        $this->packageFile = $packageFile;
        $this->broker = new Broker(new Memory());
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
     * @return Service[]
     */
    public function getServicesOperations()
    {
        $operations = array();
        foreach ($this->getServiceClasses() as $class) {
            /** @var ReflectionMethod $method */
            foreach ($class->getMethods() as $method) {
                if ($method->getName() !== '__toString' && $method->getName() !== 'getResult' && substr($method->getName(), 0, strlen('setSoapHeader')) !== 'setSoapHeader') {
                    $operations[] = new Operation($method);
                }
            }
        }
        uasort($operations, function (Operation $operationA, Operation $operationB) {
            if ($operationB->getName() === $operationA->getName()) {
                return 0;
            }
            return strnatcmp($operationA->getName(), $operationB->getName());
        });
        return $operations;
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
     * @return ReflectionClass[]
     */
    protected function getClasses($path)
    {
        $this->broker->processDirectory($path);
        return $this->broker->getClasses();
    }
}
