<?php

namespace App\Payment\Exception;

class StripeCustomerCreationException extends AbstractPaymentException
{
    /**
     * {@inheritdoc}
     *
     * @see App\Payment\Exception\AbstractPaymentException::getErrorKey()
     */
    public function getErrorKey()
    {
        return 'stripe_customer_creation_exception';
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Payment\Exception\AbstractPaymentException::getErrorMessage()
     */
    public function getErrorMessage()
    {
        return $this->getPrevious() ? $this->getPrevious()->getMessage() : $this->getMessage();
    }
}
