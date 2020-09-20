<?php

namespace App\Payment;

use App\Controller\Admin\AbstractAdminController;
use App\Entity\UpgradePlan;
use App\Entity\User;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class AbstractPayment
{
    /**
     * @var AbstractPaymentManager
     */
    private $manager;

    public function __construct(AbstractPaymentManager $manager)
    {
        $this->manager = $manager;
    }

    /**
     * @return AbstractPaymentManager
     */
    public function getManager()
    {
        return $this->manager;
    }

    /**
     * @return string
     */
    public function getSellerName()
    {
        return $this->manager->getGeneralSetting('seller_name');
    }

    /**
     * @param User $user
     *
     * @return string
     *
     * @throws \Twig\Error\Error
     */
    final public function getPaymentForm(User $user = null, AbstractAdminController $controller)
    {
        return $this->manager->getTemplating()->render($this->getPaymentFormTpl(), [
            'user' => $user,
            'settings' => $this->manager->getPaymentSettings(),
            '_ctrl' => $controller,
        ]);
    }

    /**
     * @param null $note
     *
     * @return mixed
     */
    final public function proceedSubscription(UpgradePlan $upgradePlan, $note = null)
    {
        // new subscription ([up|down]grade) means new payment (or payment cancel) which needs to be confirmed newly so we reset all required informations
        $upgradePlan->getUser()
            ->setBillingMethod($upgradePlan->getBillingMethod())
            ->setBillingPeriodicity($upgradePlan->getBillingPeriodicity())
            ->setBillingPlan($upgradePlan->getBillingPlan())
            ->setBillingPlanIsPaid(false);
        if ($upgradePlan->isFree()) {
            $status = $this->cancelSubscriptionUsingUpgradePlan($upgradePlan, $note = null);
            // no more payment so nor more payment method and periodicity, everything else has already been resetted
            $upgradePlan->getUser()->setBillingMethod(null)->setBillingPeriodicity(null)->setBillingPlanToken(null);

            return $status;
        } else {
            $upgradePlan->getUser()->setBillingPlanToken(null);

            return $this->proceedSubscriptionUsingUpgradePlan($upgradePlan);
        }
    }

    /**
     * @param mixed $event
     *
     * @return mixed
     */
    final public function handleIpn($event)
    {
        return $this->handleIpnEvent($event);
    }

    /**
     * @return string
     */
    abstract protected function getPaymentFormTpl();

    /**
     * @return bool|Response
     */
    abstract protected function proceedSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan);

    /**
     * @param string $note
     *
     * @return bool|Response
     */
    abstract protected function cancelSubscriptionUsingUpgradePlan(UpgradePlan $upgradePlan, $note = null);

    /**
     * @return bool|Response
     */
    abstract protected function handleIpnEvent(Request $request);

    /**
     * @param string $name
     * @param string $event
     *
     * @return \Symfony\Component\EventDispatcher\Event
     */
    protected function dispatchEvent($name, $event)
    {
        return $this->manager->dispatchEvent($name, $event);
    }

    /**
     * @param string $setting
     *
     * @return string
     */
    protected function getSetting($setting)
    {
        return $this->manager->getSetting($setting);
    }
}
