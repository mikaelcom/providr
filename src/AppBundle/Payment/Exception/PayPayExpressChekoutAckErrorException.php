<?php

namespace AppBundle\Payment\Exception;

use PayPal\StructType\ErrorType;

class PayPayExpressChekoutAckErrorException extends AbstractPaymentException
{
    /**
     * @var ErrorType[]
     */
    protected $errors = array();
    /**
     * @param string $message
     * @param string $code
     * @param string $previous
     */
    public function __construct($message, $code = null, $previous = null)
    {
        if (is_array($message)) {
            $this->errors = $message;
        }
        parent::__construct('', $code, $previous);
    }
    public function getErrorKey()
    {
        return 'paypal_express_checkout_ack_error_exception';
    }
    public function getErrorMessage()
    {
        return implode('. ', array_map(function ($error) {
            if ($error instanceof ErrorType) {
                return sprintf('%s (%s)', $error->getLongMessage(), $error->getErrorCode());
            }
            return '';
        }, $this->errors));
    }
}
