<?php

namespace Event\Payment;

use Tests\TestCase;

abstract class AbstractPaymentEventTest extends TestCase
{
    protected function getResourceContent($name, $subFolder = '')
    {
        return parent::getResourceContent($name, 'payment');
    }
}
