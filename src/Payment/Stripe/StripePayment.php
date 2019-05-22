<?php

namespace App\Payment\Stripe;

use Exception;
use InvalidArgumentException;
use stdClass;
use Stripe\Customer;
use Stripe\Event;
use Stripe\Subscription;
use App\Payment\AbstractPayment;
use App\Entity\UpgradePlan;
use App\Entity\User;
use App\Payment\Exception\StripeCustomerCreationException;
use App\Payment\Exception\StripeSubscriptionException;
use App\Event\Payment\StripeEvent;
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
     * {@inheritdoc}
     *
     * @see App\Payment\AbstractPayment::getPaymentFormTpl()
     */
    protected function getPaymentFormTpl()
    {
        return 'Payment/Stripe/create_account.html.twig';
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Payment\AbstractPayment::proceedSubscriptionUsingUpgradePlan()
     */
    protected function proceedSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan)
    {
        return $this->subscribeToPlan($upgradePlan);
    }

    /**
     * In this case, we have to cancel the subscription plan for the user
     * {@inheritdoc}
     *
     * @see App\Payment\AbstractPayment::cancelSubscriptionUsingUpgradePlan()
     */
    protected function cancelSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan, $note = null)
    {
        return $this->unsubscribeFromPlan($upgradePlan);
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Payment\AbstractPayment::handleIpnEvent()
     */
    protected function handleIpnEvent(Request $request)
    {
        $eventObject = json_decode($request->getContent());
        if ($eventObject instanceof stdClass && isset($eventObject->id)) {
            $this->setApiKey()->dispatchEvent(StripeEvent::NAME, new StripeEvent(Event::retrieve($eventObject->id)));
        } else {
            throw new InvalidArgumentException(sprintf('Invalid event data: %s', $eventObject));
        }
    }

    /**
     * Check wether the user has a Stripe account or not.
     *
     * @param User $user
     * @param $token
     *
     * @return string
     *
     * @throws StripeCustomerCreationException
     */
    public function checkUserStripeAccount(User $user, $token)
    {
        if (!$user->getStripeCustomerId()) {
            $this->setApiKey();
            try {
                $customer = Customer::create([
                    'email' => $user->getEmail(),
                    'description' => 'Providr.IO customer',
                    'source' => $token,
                    'metadata' => [
                        'id' => $user->getId(),
                        'username' => $user->getUsername(),
                    ],
                ]);
            } catch (Exception $e) {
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
     *
     * @throws StripeSubscriptionException|StripeCustomerCreationException
     *
     * @return bool
     */
    private function subscribeToPlan(UpgradePlan $upgradePlan)
    {
        // check that user has a Stripe account, if not create it
        $this->setApiKey()->checkUserStripeAccount($upgradePlan->getUser(), $upgradePlan->getPaymentToken());
        $subscription = Subscription::create([
            'customer' => $upgradePlan->getUser()->getStripeCustomerId(),
            'plan' => self::getStripePlan($upgradePlan),
        ]);
        if ($subscription instanceof Subscription) {
            $upgradePlan->getUser()->setBillingPlanToken($subscription->id);

            return true;
        } else {
            throw new StripeSubscriptionException($subscription);
        }
    }

    /**
     * @param UpgradePlan $upgradePlan
     *
     * @throws StripeSubscriptionException|StripeCustomerCreationException
     *
     * @return bool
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
     *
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
