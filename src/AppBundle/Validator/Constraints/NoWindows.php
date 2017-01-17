<?php

namespace AppBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class NoWindows extends Constraint
{
    const IS_NO_WINDOWS_ERROR = 'error.xml';
    protected static $errorNames = array(
        self::IS_NO_WINDOWS_ERROR => 'IS_NO_WINDOWS_ERROR',
    );
    public $description = 'error.windows.description';
    public $operation = 'error.windows.operation';
}
