<?php

namespace App\Exception;

use Exception;

class UnableToExtractWsdlArchiveException extends Exception
{
    public function __construct($message = null, $code = null, $previous = null)
    {
        parent::__construct($message ? $message : 'Unable to extract WSDL archive', $code, $previous);
    }
}
