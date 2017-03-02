<?php

namespace AppBundle\Controller\Payment;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use AppBundle\Payment\AbstractPayment;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @Route("/payment")
 */
class PaymentController extends Controller
{
    /**
     * @return AbstractPayment
     */
    protected function getPaymentService($type)
    {
        return $this->container->get(sprintf('providr.%s_payment', $type));
    }
    /**
     * @Route("/{type}/ipn", name="payment_ipn_action")
     * @Method({"POST","GET"})
     * @param string $type
     * @param Request $request
     */
    public function ipnAction($type, Request $request)
    {
        $paymentService = $this->getPaymentService($type);
        if (!$paymentService instanceof AbstractPayment) {
            throw new \InvalidArgumentException(sprintf('The type "%s" is not handled', $type));
        }
        $response = $paymentService->handleIpn($request);
        return $response instanceof Response ? $response : new Response($response, empty($response) ? Response::HTTP_NO_CONTENT : Response::HTTP_OK);
    }
}
