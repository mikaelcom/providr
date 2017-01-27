<?php

namespace Tests\Controller\Payment;


use Tests\Controller\AbstractControllerTest;

abstract class AbstractPaymentController extends AbstractControllerTest
{
    /**
     * Should return the payment controller section
     * @return string
     */
    abstract protected function getSection();
    /**
     * @param string $name
     * @return string
     */
    protected function getResourceContent($name)
    {
        return file_get_contents(sprintf(__DIR__ . '/../../resources/payment/%s/%s', $this->getSection(), $name));
    }
}
