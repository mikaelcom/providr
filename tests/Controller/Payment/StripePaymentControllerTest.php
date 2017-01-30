<?php

namespace Tests\Controller\Payment;

class StripePaymentControllerTest extends AbstractPaymentController
{
    /**
     * {@inheritDoc}
     * @see \AppBundle\Controller\Payment\AbstractPaymentController::getSection()
     */
    protected function getSection()
    {
        return 'stripe';
    }
    /**
     *
     */
    public function testCustomerSubscriptionCreatedIpnAction()
    {
        $this->sendRequest('POST', '/payment/stripe/ipn', $this->getResourceContent('event.customer.subscription.created.json'));
        $this->assertSame(204, $this->client->getResponse()->getStatusCode());
    }
    /**
     *
     */
    public function testCustomerSubscriptionDeletedIpnAction()
    {
        $this->sendRequest('POST', '/payment/stripe/ipn', $this->getResourceContent('event.customer.subscription.deleted.json'));
        $this->assertSame(204, $this->client->getResponse()->getStatusCode());
    }
}
