<?php

namespace AppBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class Xml extends Constraint
{
    const IS_XML_ERROR = 'error.xml';
    protected static $errorNames = array(
        self::IS_XML_ERROR => 'IS_XML_ERROR',
    );
    public $message = 'error.xml';
}
