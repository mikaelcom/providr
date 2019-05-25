<?php

namespace App\Controller\Payment;

use InvalidArgumentException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Payment\AbstractPayment;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @Route("/payment")
 */
class PaymentController extends AbstractController
{
    protected $paymentMethods = [];

    public function setPaymentMethods(array $paymentMethods): PaymentController
    {
        $this->paymentMethods = $paymentMethods;

        return $this;
    }

    /**
     * @param $type
     *
     * @return AbstractPayment
     */
    protected function getPaymentService($type)
    {
        return $this->paymentMethods[$type];
    }

    /**
     * @Route("/{type}/ipn", name="payment_ipn_action", methods={"POST","GET"})
     *
     * @param string  $type
     * @param Request $request
     *
     * @return mixed|Response
     */
    public function ipnAction($type, Request $request)
    {
        $paymentService = $this->getPaymentService($type);
        if (!$paymentService instanceof AbstractPayment) {
            throw new InvalidArgumentException(sprintf('The type "%s" is not handled', $type));
        }
        $response = $paymentService->handleIpn($request);

        return $response instanceof Response ? $response : new Response($response, empty($response) ? Response::HTTP_NO_CONTENT : Response::HTTP_OK);
    }
}
