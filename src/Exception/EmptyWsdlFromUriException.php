<?php

namespace App\Exception;

use Exception;

class EmptyWsdlFromUriException extends Exception
{
    public function __construct($message = null, $code = null, $previous = null)
    {
        parent::__construct($message ? $message : 'The WSDL provided by the URI is empty', $code, $previous);
    }
}
