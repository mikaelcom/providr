<?php

namespace AppBundle\Entity;

class UpgradePlan
{
    /**
     * Plan for private projects
     * @var string
     */
    const PLAN_PRIVATE = 'private_projects';
    /**
     * Plan for public projects
     * @var string
     */
    const PLAN_PUBLIC = 'public_projects';
    /**
     * @var string
     */
    const PERIODICITY_MONTHLY = 'monthly';
    /**
     * @var string
     */
    const PERIODICITY_YEARLY = 'yearly';
    /**
     * @var User
     */
    protected $user;
    /**
     * @see User::BILLING_*
     * @var int
     */
    protected $billingPlan;
    /**
     * paypal, stripe
     * @var string
     */
    protected $billingMethod;
    /**
     * monthly, yearly
     * @var string
     */
    protected $billingPeriodicity;
    /**
     * specific to payment method
     * @var string
     */
    protected $paymentToken;
    /**
     * @return boolean
     */
    public function isFree()
    {
        return $this->getAmount() === 0;
    }
    /**
     * @return string
     */
    public function getPlan()
    {
        return User::getPlanValue($this->getBillingPlan());
    }
    /**
     * @return the $amount
     */
    public function getAmount()
    {
        return $this->getUser()->getPlanFee($this->getBillingPlan(), $this->getPeriodicityFactor());
    }
    /**
     * @param string $periodicity
     * @return number
     */
    public function getPeriodicityFactor($periodicity = null)
    {
        $periodicity = $periodicity ? $periodicity : $this->getBillingPeriodicity();
        $factor = 1;
        switch ($periodicity) {
            case self::PERIODICITY_MONTHLY:
                $factor = 1;
                break;
            case self::PERIODICITY_YEARLY:
                $factor = 12;
                break;
        }
        return $factor;
    }
    /**
     * @return string
     */
    public function getDescription()
    {
        return 'Providr.IO subscription plan';
    }
    /**
     /**
     * @return the $billingMethod
     */
    public function getBillingMethod()
    {
        return $this->billingMethod;
    }
    /**
     * @param string $billingMethod
     * @return UpgradePlan
     */
    public function setBillingMethod($billingMethod)
    {
        $this->billingMethod = $billingMethod;
        return $this;
    }
    /**
     * @return the $billingPeriodicity
     */
    public function getBillingPeriodicity()
    {
        return $this->billingPeriodicity;
    }
    /**
     * @param string $billingPeriodicity
     * @return UpgradePlan
     */
    public function setBillingPeriodicity($billingPeriodicity)
    {
        $this->billingPeriodicity = $billingPeriodicity;
        return $this;
    }
    /**
     * @return the $paymentToken
     */
    public function getPaymentToken()
    {
        return $this->paymentToken;
    }
    /**
     * @param string $paymentToken
     * @return UpgradePlan
     */
    public function setPaymentToken($paymentToken)
    {
        $this->paymentToken = $paymentToken;
        return $this;
    }
    /**
     * @return the $billingPlan
     */
    public function getBillingPlan()
    {
        return $this->billingPlan;
    }
    /**
     * @param number $billingPlan
     * @return UpgradePlan
     */
    public function setBillingPlan($billingPlan)
    {
        $this->billingPlan = $billingPlan;
        return $this;
    }
    /**
     * @return User the $user
     */
    public function getUser()
    {
        return $this->user;
    }
    /**
     * @param User $user
     * @return UpgradePlan
     */
    public function setUser($user)
    {
        $this->user = $user;
        return $this;
    }
}
