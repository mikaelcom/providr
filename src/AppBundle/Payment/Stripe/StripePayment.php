<?php

namespace AppBundle\Payment\Stripe;

use Stripe\Customer;
use Stripe\Event;
use Stripe\Subscription;
use AppBundle\Payment\AbstractPayment;
use AppBundle\Entity\UpgradePlan;
use AppBundle\Entity\User;
use AppBundle\Payment\Exception\StripeCustomerCreationException;
use AppBundle\Payment\Exception\StripeSubscriptionException;
use AppBundle\Event\Payment\StripeEvent;
use AppBundle\Payment\Stripe\StripeManager;
use Symfony\Component\HttpFoundation\Request;

class StripePayment extends AbstractPayment
{
    /**
     * @var string
     */
    const MONTHLY_PAID_PRIVATE_PLAN = 'private_plan_monthly';
    /**
     * @var string
     */
    const YEARLY_PAID_PRIVATE_PLAN = 'private_plan_yearly';
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::getPaymentFormTpl()
     */
    protected function getPaymentFormTpl()
    {
        return 'AppBundle:Payment:Stripe/create_account.html.twig';
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::proceedSubscriptionUsingUpgradePlan()
     */
    protected function proceedSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan)
    {
        return $this->subscribeToPlan($upgradePlan);
    }
    /**
     * In this case, we have to cancel the subscription plan for the user
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::cancelSubscriptionUsingUpgradePlan()
     */
    protected function cancelSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan, $note = null)
    {
        return $this->unsubscribeFromPlan($upgradePlan);
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::handleIpnEvent()
     */
    protected function handleIpnEvent(Request $request)
    {
        $eventObject = json_decode($request->getContent());
        if ($eventObject instanceof \stdClass && isset($eventObject->id)) {
            $this->setApiKey()->dispatchEvent(StripeEvent::NAME, new StripeEvent(Event::retrieve($eventObject->id)));
        } else {
            throw new \InvalidArgumentException(sprintf('Invalid event data: %s', $eventObject));
        }
    }
    /**
     * Check wether the user has a Stripe account or not
     * @param User $user
     * @throws StripeCustomerCreationException
     * @return string
     */
    public function checkUserStripeAccount(User $user, $token)
    {
        if (!$user->getStripeCustomerId()) {
            $this->setApiKey();
            try {
                $customer = Customer::create(array(
                    'email' => $user->getEmail(),
                    'description' => 'Providr.IO customer',
                    'source' => $token,
                    'metadata' => array(
                        'id' => $user->getId(),
                        'username' => $user->getUsername(),
                    ),
                ));
            } catch (\Exception $e) {
                throw new StripeCustomerCreationException(null, null, $e);
            }
            if ($customer instanceof Customer) {
                $user->setStripeCustomerId($customer->id);
            } else {
                throw new StripeCustomerCreationException();
            }
        }
        return $user->getStripeCustomerId();
    }
    /**
     * @param UpgradePlan $upgradePlan
     * @throws StripeSubscriptionException|StripeCustomerCreationException
     * @return boolean
     */
    private function subscribeToPlan(UpgradePlan $upgradePlan)
    {
        // check that user has a Stripe account, if not create it
        $this->setApiKey()->checkUserStripeAccount($upgradePlan->getUser(), $upgradePlan->getPaymentToken());
        $subscription = Subscription::create(array(
            'customer' => $upgradePlan->getUser()->getStripeCustomerId(),
            'plan' => self::getStripePlan($upgradePlan),
        ));
        if ($subscription instanceof Subscription) {
            $upgradePlan->getUser()->setBillingPlanToken($subscription->id);
            return true;
        } else {
            throw new StripeSubscriptionException($subscription);
        }
    }
    /**
     *
     * @param UpgradePlan $upgradePlan
     * @throws StripeSubscriptionException|StripeCustomerCreationException
     * @return boolean
     */
    private function unsubscribeFromPlan(UpgradePlan $upgradePlan)
    {
        $this->setApiKey();
        $subscription = Subscription::retrieve($upgradePlan->getUser()->getBillingPlanToken());
        if ($subscription instanceof Subscription) {
            $subscription->cancel();
            return true;
        } else {
            throw new StripeSubscriptionException($subscription);
        }
    }
    /**
     * @return StripePayment
     */
    private function setApiKey()
    {
        $this->getManager()->initApi();
        return $this;
    }
    /**
     * @param UpgradePlan $plan
     * @return string
     */
    public static function getStripePlan(UpgradePlan $plan)
    {
        $stripePlan = '';
        switch ((int) $plan->getBillingPlan()) {
            case User::PLAN_PRIVATE:
                switch ($plan->getBillingPeriodicity()) {
                    case UpgradePlan::PERIODICITY_MONTHLY:
                        $stripePlan = self::MONTHLY_PAID_PRIVATE_PLAN;
                        break;
                    case UpgradePlan::PERIODICITY_YEARLY:
                        $stripePlan = self::YEARLY_PAID_PRIVATE_PLAN;
                        break;
                }
                break;
            case User::PLAN_PUBLIC:
                break;
        }
        return $stripePlan;
    }
    /**
     * @return StripeManager
     */
    public function getManager()
    {
        return parent::getManager();
    }
}
