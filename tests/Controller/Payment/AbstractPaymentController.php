<?php

namespace Tests\Controller\Payment;

use Tests\Controller\AbstractControllerTest;

abstract class AbstractPaymentController extends AbstractControllerTest
{
    /**
     * @param string $name
     *
     * @return string
     */
    protected function getResourceContent($name, $subFolder = '')
    {
        return parent::getResourceContent($name, 'payment');
    }
}
