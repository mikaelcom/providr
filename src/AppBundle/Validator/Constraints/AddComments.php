<?php

namespace AppBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class AddComments extends Constraint
{
    const ADD_COMMENTS_ERROR = 'error.xml';
    protected static $errorNames = array(
        self::ADD_COMMENTS_ERROR => 'ADD_COMMENTS_ERROR',
    );
    public $message = 'error.xml';
}
