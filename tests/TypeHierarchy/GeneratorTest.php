<?php

namespace Tests\TypeHierarchy;

use Tests\TestCase;
use TokenReflection\Broker;
use TokenReflection\Broker\Backend\Memory;
use TokenReflection\ReflectionMethod;
use TokenReflection\ReflectionClass;

class GeneratorTest extends TestCase
{
    protected function getSection()
    {
        return 'typehierarchy';
    }
    public function testReflection()
    {
        $broker = new Broker(new Memory());
        $broker->processDirectory('/var/www/workspace/providr/vendor/wsdltophp/package-paypal');
        $class = $broker->getClass('PayPal\ServiceType\Set');
        $method = $class->getMethod('SetExpressCheckout');
        $this->getParameters($method, $broker, 1);
    }
    function getParameters(ReflectionMethod $method, $broker, $indent)
    {
        foreach ($method->getParameters() as $parameter) {
            /** @var \TokenReflection\ReflectionParameter $parameter */
            echo PHP_EOL . (str_repeat("\t", $indent)) . $parameter->getName() . ' - ' . $parameter->getClassName();
            $parameterClass = $broker->getClass($parameter->getClassName());
            if ($parameterClass && $parameterClass->hasMethod('__construct')) {
                $this->getProperties($parameterClass, $broker, $indent);
            } else {
                echo $parameter->getType() . ' - ' . json_encode($parameter->getDefaultValue()) . ' - ' . json_encode($parameter->getAnnotations());
            }
        }
    }
    function getProperties(ReflectionClass $class, Broker $broker, $indent)
    {
        foreach ($class->getProperties() as $property) {
            /** @var \TokenReflection\ReflectionProperty $property */
            echo PHP_EOL . (str_repeat("\t", $indent)) . $property->getName() . ' - ' . json_encode($property->getAnnotation('var'));
            $vars = str_replace('[]', '', $property->getAnnotation('var'));
            $setProperty = 'set' . ucfirst($property->getName());
            $setPropertyMethod = $class->hasMethod($setProperty) ? $class->getMethod($setProperty) : null;
            $uses = $setPropertyMethod ? $setPropertyMethod->getAnnotation('uses') : null;
            if (!is_array($vars)) {
                $vars = array(
                    $vars
                );
            }
            foreach ($vars as $var) {
                if ($broker->hasClass($var)) {
                    $this->getProperties($broker->getClass($var), $broker, $indent + 1);
                } else {
                    echo ' - ' . $var;
                }
            }
            if (is_array($uses)) {
                foreach ($uses as $use) {
                    echo PHP_EOL . (str_repeat("\t", $indent + 1)) . $use;
                    if (stripos($use, '::valueIsValid') > 0) {
                        $parts = explode('::', $use);
                        $className = implode('', array_slice($parts, 0, 1));
                        $constants = $broker->getClass($className)->getConstants();
                        asort($constants);
                        foreach ($constants as $constant) {
                            echo PHP_EOL . (str_repeat("\t", $indent + 2)) . $constant;
                        }
                    }
                }
            }
        }
    }
}
