<?php

namespace AppBundle\Payment\Exception;

class StripeCustomerCreationException extends AbstractPaymentException
{
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\Exception\AbstractPaymentException::getErrorKey()
     */
    public function getErrorKey()
    {
        return 'stripe_customer_creation_exception';
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\Exception\AbstractPaymentException::getErrorMessage()
     */
    public function getErrorMessage()
    {
        return $this->getPrevious() ? $this->getPrevious()->getMessage() : $this->getMessage();
    }
}
