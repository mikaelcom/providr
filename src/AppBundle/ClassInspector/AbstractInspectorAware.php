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
}
