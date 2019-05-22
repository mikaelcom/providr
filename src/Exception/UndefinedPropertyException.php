<?php

namespace App\Exception;

use Exception;

class UndefinedPropertyException extends Exception
{
    public function __construct($message = null, $code = null, $previous = null)
    {
        parent::__construct($message ? $message : 'The property is not defined', $code, $previous);
    }
}
