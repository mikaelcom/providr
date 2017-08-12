<?php

namespace AppBundle\ClassInspector;

abstract class AbstractInspectorAware
{
    /**
     * @var Inspector
     */
    protected $inspector;
    /**
     * @param Inspector $inspector
     */
    public function __construct(Inspector $inspector)
    {
        $this->inspector = $inspector;
    }
    /**
     * @param string $reflection
     * @param string $annotationName
     * @return string|mixed
     */
    public function getAnnotation($reflection, $annotationName = null)
    {
        $annotation = '';
        /** @var \ReflectionClass|\ReflectionProperty $reflection */
        if (method_exists($reflection, 'getDocComment')) {
            $annotation = $reflection->getDocComment();
            if (!empty($annotationName)) {
                foreach (explode("\n", $annotation) as $line) {
                    if (stripos($line, $annotationName) !== false) {
                        $matches = [];
                        preg_match('/\*\s@' . $annotationName . '\s(.*)/', $line, $matches);
                        $annotation = array_key_exists(1, $matches) ? $matches[1] : '';
                        break;
                    }
                }
            }
        } elseif ($reflection instanceof \ReflectionParameter && stripos($reflection->getType(), '\\') !== false) {
            return $this->getAnnotation(new \ReflectionClass($reflection->getType()), $annotationName);
        }
        return $annotation;
    }
}
