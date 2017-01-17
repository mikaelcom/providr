<?php

namespace AppBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class NoLocalhost extends Constraint
{
    const IS_NO_LOCALHOST_ERROR = 'error.xml';
    protected static $errorNames = array(
        self::IS_NO_LOCALHOST_ERROR => 'IS_NO_LOCALHOST_ERROR',
    );
    public $message = 'error.xml';
}
