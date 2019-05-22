<?php

namespace App\Payment\Exception;

class PaymentException extends AbstractPaymentException
{
    /**
     * {@inheritdoc}
     *
     * @see App\Payment\Exception\AbstractPaymentException::getErrorKey()
     */
    public function getErrorKey()
    {
        return 'payment_exception';
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Payment\Exception\AbstractPaymentException::getErrorMessage()
     */
    public function getErrorMessage()
    {
        return $this->getMessage() ? $this->getMessage() : 'payment error';
    }
}
