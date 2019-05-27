<?php

namespace App\Payment\Exception;

class StripeSubscriptionException extends AbstractPaymentException
{
    /**
     * {@inheritdoc}
     *
     * @see App\Payment\Exception\AbstractPaymentException::getErrorKey()
     */
    public function getErrorKey()
    {
        return 'strip_subscription_exception';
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
