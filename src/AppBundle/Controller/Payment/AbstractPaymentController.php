<?php

namespace AppBundle\Controller\Payment;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use AppBundle\Payment\AbstractPayment;

abstract class AbstractPaymentController extends Controller
{
    /**
     * Should return the payment controller section
     * @return string
     */
    abstract protected function getSection();
    /**
     * @return AbstractPayment
     */
    protected function getPaymentService()
    {
        return $this->container->get(sprintf('providr.%s_payment', $this->getSection()));
    }
}
