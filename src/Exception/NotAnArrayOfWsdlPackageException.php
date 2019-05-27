<?php

namespace App\Exception;

use Exception;

class NotAnArrayOfWsdlPackageException extends Exception
{
    public function __construct($message = null, $code = null, $previous = null)
    {
        parent::__construct($message ? $message : 'The parameter is not an array of WSDL packages', $code, $previous);
    }
}
