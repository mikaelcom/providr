<?php

namespace AppBundle\EventListener\Payment;

use AppBundle\Event\Payment\AbstractPaymentEvent;
use AppBundle\Entity\User;
use AppBundle\Entity\Invoice;

class PaymentListener extends AbstractPaymentListener
{
    /**
     * @param AbstractPaymentEvent $event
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
     */
    public function onSubscriptionDeleted(AbstractPaymentEvent $event)
    {
        $user = $this->getEventUser($event);
        if ($user instanceof User) {
            $user->setBillingPlanIsActive(false);
            $this->persistAndFlush($user);
        }
    }
    /**
     * @param AbstractPaymentEvent $event
     */
    public function onInvoiceCreated(AbstractPaymentEvent $event)
    {
        $this->createOnceOrFindInvoice($event);
    }
    /**
     * @param AbstractPaymentEvent $event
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
                    $user->setBillingPlanIsActive(true)->setBillingPlanIsPaid(true);
                }
                $this->persistAndFlush(array(
                    $invoice,
                    $user,
                ));
            }
        }
    }
    /**
     * @param AbstractPaymentEvent $event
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
     * @return User
     */
    protected function getEventUser(AbstractPaymentEvent $event)
    {
        return $this->getUserRepository()->findOneBy($event->getUserIdentificationFields());
    }
    /**
     * @param AbstractPaymentEvent $event
     * @return Invoice|NULL
     */
    protected function createOnceOrFindInvoice(AbstractPaymentEvent $event)
    {
        $user = $this->getEventUser($event);
        $invoice = null;
        if ($user instanceof User) {
            $params = array_merge($event->getInvoiceIdentificationFields(), array(
                'user' => $user,
            ));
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
