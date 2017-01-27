<?php

namespace Tests\Controller\Payment;

use AppBundle\Controller\Payment\StripePaymentController;

class StripePaymentControllerTest extends AbstractPaymentController
{
    /**
     * {@inheritDoc}
     * @see \AppBundle\Controller\Payment\AbstractPaymentController::getSection()
     */
    protected function getSection()
    {
        return StripePaymentController::SECTION;
    }
    /**
     *
     */
    public function testIpnAction()
    {
        $this->sendRequest('POST', '/stripe/ipn', $this->getResourceContent('event.invoice.updated.json'));
        print_r($this->client->getResponse());
    }
}
