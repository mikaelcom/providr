<?php

namespace AppBundle\Payment\Exception;

class PaymentException extends AbstractPaymentException
{
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\Exception\AbstractPaymentException::getErrorKey()
     */
    public function getErrorKey()
    {
        return 'payment_exception';
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\Exception\AbstractPaymentException::getErrorMessage()
     */
    public function getErrorMessage()
    {
        return $this->getMessage() ? $this->getMessage() : 'payment error';
    }
}
