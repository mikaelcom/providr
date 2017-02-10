<?php

namespace AppBundle\Payment\Exception;

class StripeSubscriptionException extends AbstractPaymentException
{
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\Exception\AbstractPaymentException::getErrorKey()
     */
    public function getErrorKey()
    {
        return 'strip_subscription_exception';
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
