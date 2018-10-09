<?php

namespace Tests\Controller\Payment;

class PayPalPaymentControllerTest extends AbstractPaymentController
{
    /**
     * {@inheritDoc}
     * @see \AppBundle\Controller\Payment\AbstractPaymentController::getSection()
     */
    protected function getSection()
    {
        return 'paypal';
    }

    /**
     *
     */
    public function testExpressCheckoutCompletedIpnAction()
    {
        $this->sendRequest('POST', '/payment/paypal/ipn', null, json_decode($this->getResourceContent('event.express_checkout.completed.json'), true));
        $this->assertSame(204, $this->client->getResponse()->getStatusCode());
    }

    /**
     *
     */
    public function testRecurringPaymentIpnAction()
    {
        $this->sendRequest('POST', '/payment/paypal/ipn', null, json_decode($this->getResourceContent('event.recurring_payment.json'), true));
        $this->assertSame(204, $this->client->getResponse()->getStatusCode());
    }
}
