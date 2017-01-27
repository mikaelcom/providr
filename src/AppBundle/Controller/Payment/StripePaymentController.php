<?php

namespace AppBundle\Controller\Payment;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @Route("/stripe")
 */
class StripePaymentController extends AbstractPaymentController
{
    /**
     * @var string
     */
    const SECTION = 'stripe';
    /**
     * {@inheritDoc}
     * @see \AppBundle\Controller\Payment\AbstractPaymentController::getSection()
     */
    protected function getSection()
    {
        return self::SECTION;
    }
    /**
     * @Route("/ipn", name="stripe_payment_ipn")
     * @Method({"POST"})
     */
    public function ipnAction(Request $request)
    {
        $response = $this->getPaymentService()->handleIpn($request->getContent());
        return $response instanceof Response ? $response : new Response($response);
    }
}
