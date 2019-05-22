<?php

namespace App\Exception;

use Exception;

class EmptyWsdlContentException extends Exception
{
    public function __construct($message = null, $code = null, $previous = null)
    {
        parent::__construct($message ? $message : 'The WSDL provided by the content is empty', $code, $previous);
    }
}
