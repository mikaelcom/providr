<?php

namespace App\Payment\Exception;

use PayPal\StructType\ErrorType;

class PayPalExpressChekoutAckErrorException extends AbstractPaymentException
{
    /**
     * https://developer.paypal.com/docs/classic/express-checkout/ht_ec_fundingfailure10486.
     *
     * @var int
     */
    const REDIRECT_TO_PAYPAL_ON_ERROR_CODE = '10486';
    /**
     * @var ErrorType[]
     */
    protected $errors = [];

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

    /**
     * @return bool
     */
    public function mustRedirectToPayPal()
    {
        $mustRedirectToPayPal = false;
        foreach ($this->errors as $error) {
            if ($error instanceof ErrorType && self::REDIRECT_TO_PAYPAL_ON_ERROR_CODE === (string) $error->getErrorCode()) {
                $mustRedirectToPayPal = true;
                break;
            }
        }

        return $mustRedirectToPayPal;
    }
}
