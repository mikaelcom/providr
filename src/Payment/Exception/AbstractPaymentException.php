<?php

namespace App\Payment\Exception;

use Exception;

abstract class AbstractPaymentException extends Exception
{
    /**
     * Should return the error key to construct the url and identify it afterward.
     *
     * @return string
     */
    abstract public function getErrorKey();

    /**
     * Should return the error message.
     *
     * @return string
     */
    abstract public function getErrorMessage();
}
