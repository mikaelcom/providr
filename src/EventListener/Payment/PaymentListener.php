<?php

namespace App\EventListener\Payment;

use App\Event\Payment\AbstractPaymentEvent;
use App\Entity\User;
use App\Entity\Invoice;
use DateTime;

class PaymentListener extends AbstractPaymentListener
{
    /**
     * @param AbstractPaymentEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function onSubscriptionCreated(AbstractPaymentEvent $event)
    {
        $user = $this->getEventUser($event);
        if ($user instanceof User) {
            $user->setBillingPlanToken($event->getSubscriptionToken());
            $this->persistAndFlush($user);
        }
    }

    /**
     * @param AbstractPaymentEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function onInvoiceCreated(AbstractPaymentEvent $event)
    {
        $this->createOnceOrFindInvoice($event);
    }

    /**
     * @param AbstractPaymentEvent $event
     *
     * @throws \Exception
     */
    public function onInvoicePaid(AbstractPaymentEvent $event)
    {
        $user = $this->getEventUser($event);
        if ($user instanceof User) {
            $invoice = $this->createOnceOrFindInvoice($event);
            if ($invoice instanceof Invoice) {
                $invoice->setStatus(Invoice::STATUS_PAID);
                if (!$invoice->getToken() && !empty($token = $event->getInvoiceToken())) {
                    $invoice->setToken($token);
                }
                $subscription = $event->getSubscriptionToken();
                if (!empty($subscription) && $subscription === $user->getBillingPlanToken()) {
                    $user->setBillingPlanIsPaid(true)->renewPlanEndAt(null, new DateTime());
                }
                $this->persistAndFlush([
                    $invoice,
                    $user,
                ]);
            }
        }
    }

    /**
     * @param AbstractPaymentEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    public function onInvoiceUnPaid(AbstractPaymentEvent $event)
    {
        $user = $this->getEventUser($event);
        if ($user instanceof User) {
            $invoice = $this->createOnceOrFindInvoice($event);
            if ($invoice instanceof Invoice) {
                $invoice->setStatus(Invoice::STATUS_UNPAID);
                $this->persistAndFlush($invoice);
            }
        }
    }

    /**
     * @param AbstractPaymentEvent $event
     *
     * @return User
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    protected function getEventUser(AbstractPaymentEvent $event)
    {
        return $this->getUserRepository()->findOneBy($event->getUserIdentificationFields());
    }

    /**
     * @param AbstractPaymentEvent $event
     *
     * @return Invoice|null
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    protected function createOnceOrFindInvoice(AbstractPaymentEvent $event)
    {
        $user = $this->getEventUser($event);
        $invoice = null;
        if ($user instanceof User) {
            $params = array_merge($event->getInvoiceIdentificationFields(), [
                'user' => $user,
            ]);
            $invoice = $this->getInvoiceRepository()->findOneBy($params);
            if (!$invoice instanceof Invoice) {
                $invoice = new Invoice();
                $invoice->setAmount($event->getAmount())
                    ->setToken($event->getInvoiceToken())
                    ->setUser($user)
                    ->setTitle($event->getInvoiceTitle())
                    ->setPlan($event->getPlan())
                    ->setPaymentMethod($event->getMethod());
                $this->persistAndFlush($invoice);
            }
        }

        return $invoice;
    }
}
