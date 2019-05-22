<?php

namespace App\Entity;

use DateInterval;
use DateTime;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Criteria;
use FOS\UserBundle\Model\User as FOSUSer;
use EmailChecker\Constraints as EmailCheckerAssert;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * @ORM\Entity
 * @ORM\Table(name="user")
 * @ORM\HasLifecycleCallbacks()
 * @UniqueEntity(fields={"email"}, message="user.email.already_used")
 * @ORM\Entity(repositoryClass="App\Repository\UserRepository")
 */
class User extends FOSUSer
{
    use Traits\SeoIndexable, Traits\Timestampable, Traits\ArrayUtility;
    /**
     * free default plan.
     *
     * @var int
     */
    const PLAN_PUBLIC = 0;
    /**
     * free default plan fee.
     *
     * @var int
     */
    const PLAN_PUBLIC_FEE = 0;
    /**
     * private plan.
     *
     * @var int
     */
    const PLAN_PRIVATE = 1;
    /**
     * private plan fee.
     *
     * @var int
     */
    const PLAN_PRIVATE_FEE = 5;
    /**
     * private plan factor for yearly subscription (one month discount).
     *
     * @var int
     */
    const PLAN_PRIVATE_YEARLY_FACTOR = 11;
    /**
     * @var int
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;
    /**
     * @Assert\Email()
     * @EmailCheckerAssert\NotThrowawayEmail
     *
     * @var string
     */
    protected $email;
    /**
     * @var bool
     * @ORM\Column(type="boolean", nullable=true, options={"default":0})
     */
    private $optin;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    private $name;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    private $billingAddress;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    private $billingZip;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    private $billingCity;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":"","length"=5})
     */
    private $billingCountry;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":"","length"=20})
     */
    private $billingMethod;
    /**
     * @var string
     * @ORM\Column(type="integer", options={"default":0})
     */
    private $billingPlan = self::PLAN_PUBLIC;
    /**
     * @var string
     * @ORM\Column(type="boolean", options={"default":0})
     */
    private $billingPlanIsPaid = false;
    /**
     * Extenal platform subscription id.
     *
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    private $billingPlanToken;
    /**
     * @var DateTime
     * @ORM\Column(type="datetime", nullable=true, options={"default":null})
     */
    private $billingPlanEndAt;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":"","length"=20})
     */
    private $billingPeriodicity;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    private $stripeCustomerId;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    private $payPalCustomerId;
    /**
     * used for form.
     *
     * @var string
     */
    public $currentPassword;
    /**
     * @var string
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    public $phoneNumberIQY446;
    /**
     * @var ArrayCollection
     * @ORM\OneToMany(targetEntity="App\Entity\Wsdl", mappedBy="user")
     * @ORM\OrderBy({"name" = "ASC"})
     */
    private $wsdls;
    /**
     * @var ArrayCollection
     * @ORM\OneToMany(targetEntity="App\Entity\Email", mappedBy="user")
     * @ORM\OrderBy({"sent" = "DESC"})
     */
    private $emails;
    /**
     * @var ArrayCollection
     * @ORM\OneToMany(targetEntity="App\Entity\Invoice", mappedBy="user")
     * @ORM\OrderBy({"createdAt" = "DESC"})
     */
    private $invoices;
    /**
     * @var ArrayCollection
     * @ORM\OneToMany(targetEntity="App\Entity\Feedback", mappedBy="user")
     * @ORM\OrderBy({"createdAt" = "DESC"})
     */
    private $feedbacks;

    /**
     * User constructor.
     */
    public function __construct()
    {
        parent::__construct();
        $this->wsdls = new ArrayCollection();
        $this->emails = new ArrayCollection();
        $this->invoices = new ArrayCollection();
        $this->feedbacks = new ArrayCollection();
    }

    /**
     * @ORM\PrePersist
     */
    public function setMeta()
    {
        $this->metaTitle = $this->username;
        $this->metaDescription = $this->username;
        $this->metaKeywords = $this->username;
    }

    /**
     * @ORM\PreUpdate()
     */
    public function updateMeta()
    {
        $this->metaTitle = $this->name ? $this->name : $this->username;
        $this->metaDescription = $this->name ? $this->name : $this->username;
        $this->metaKeywords = $this->name ? $this->name : $this->username;
    }

    /**
     * @return string
     */
    public function getFullName()
    {
        return empty($this->name) ? $this->username : $this->name;
    }

    /**
     * @return string
     */
    public function displayName()
    {
        return $this->getFullName();
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return $this->getFullName();
    }

    /**
     * @return string
     */
    public function getGravatarUrl()
    {
        return sprintf('https://www.gravatar.com/avatar/%s', md5(trim(strtolower($this->email))));
    }

    /**
     * @return bool
     */
    public function isBillingAddressComplete()
    {
        return !empty($this->billingAddress) && !empty($this->billingCity) && !empty($this->billingCountry) && !empty($this->billingZip);
    }

    /**
     * @return int[]
     */
    public static function getAvailablePlans()
    {
        return [
            self::PLAN_PUBLIC,
            self::PLAN_PRIVATE,
        ];
    }

    /**
     * @param int $plan
     *
     * @return bool
     */
    public static function planIsValid($plan)
    {
        return in_array($plan, self::getAvailablePlans(), true);
    }

    /**
     * @param string|int $plan
     *
     * @return int|string
     */
    public static function getPlanValue($plan)
    {
        $value = null;
        if (UpgradePlan::PLAN_PUBLIC === $plan) {
            $value = self::PLAN_PUBLIC;
        }
        if (UpgradePlan::PLAN_PRIVATE === $plan) {
            $value = self::PLAN_PRIVATE;
        }
        if (self::PLAN_PUBLIC === (int) $plan) {
            $value = UpgradePlan::PLAN_PUBLIC;
        }
        if (self::PLAN_PRIVATE === (int) $plan) {
            $value = UpgradePlan::PLAN_PRIVATE;
        }

        return $value;
    }

    /**
     * @return bool
     */
    public function isPublicPlan()
    {
        return self::PLAN_PUBLIC === $this->billingPlan;
    }

    /**
     * @return bool
     */
    public function isPrivatePlan()
    {
        return self::PLAN_PRIVATE === $this->billingPlan;
    }

    /**
     * @return bool
     *
     * @throws \Exception
     */
    public function canUsePlan()
    {
        return $this->isPublicPlan() || ($this->isPrivatePlan() && $this->billingPlanIsPaid && $this->billingPlanEndAt > new DateTime());
    }

    /**
     * @return bool
     *
     * @throws \Exception
     */
    public function canHavePrivateProject()
    {
        return $this->isPrivatePlan() && $this->canUsePlan();
    }

    /**
     * @param string $mode
     *
     * @return bool
     *
     * @throws \Exception
     */
    public function canCreateProjectInMode($mode)
    {
        $can = false;
        switch ((int) $mode) {
            case Wsdl::MODE_PRIVATE:
                $can = $this->canHavePrivateProject();
                break;
            case Wsdl::MODE_PUBLIC:
                $can = true;
                break;
        }

        return $can;
    }

    /**
     * @return bool
     */
    public function privatePlanIsWaitingPaymentConfirmation()
    {
        return $this->isPrivatePlan() && false === $this->billingPlanIsPaid;
    }

    /**
     * @param $mode
     *
     * @return bool
     */
    public function paymentConfirmationIsExpectedForMode($mode)
    {
        $is = false;
        switch ((int) $mode) {
            case Wsdl::MODE_PRIVATE:
                $is = $this->privatePlanIsWaitingPaymentConfirmation();
                break;
            case Wsdl::MODE_PUBLIC:
                $is = false;
                break;
        }

        return $is;
    }

    /**
     * @param null $plan
     *
     * @return string
     */
    public function getPlanTranslation($plan = null)
    {
        $plan = self::planIsValid($plan) ? $plan : $this->billingPlan;
        $translation = '';
        switch ($plan) {
            case self::PLAN_PUBLIC:
                $translation = 'billing.plan.public';
                break;
            case self::PLAN_PRIVATE:
                $translation = 'billing.plan.private';
                break;
        }

        return $translation;
    }

    /**
     * @param int  $plan
     * @param null $periodicity
     *
     * @return int
     */
    public function getPlanFee($plan, $periodicity = null)
    {
        $plan = self::planIsValid($plan) ? $plan : $this->billingPlan;
        $fee = 0;
        $factor = 1;
        switch ($plan) {
            case self::PLAN_PUBLIC:
                $fee = self::PLAN_PUBLIC_FEE;
                break;
            case self::PLAN_PRIVATE:
                $fee = self::PLAN_PRIVATE_FEE;
                break;
        }
        if (UpgradePlan::PERIODICITY_YEARLY === $periodicity) {
            $factor = self::PLAN_PRIVATE_YEARLY_FACTOR;
        }

        return $fee * $factor;
    }

    /**
     * Allows to force billingPlanEndAt date renew based on plan periodicity.
     *
     * @param string   $periodicity
     * @param DateTime $fromDate
     *
     * @return User
     *
     * @throws \Exception
     */
    public function renewPlanEndAt($periodicity = null, DateTime $fromDate = null)
    {
        $periodicity = empty($periodicity) ? $this->billingPeriodicity : $periodicity;
        $fromDate = empty($fromDate) ? $this->billingPlanEndAt : $fromDate;
        $duration = 0;
        switch ($periodicity) {
            case UpgradePlan::PERIODICITY_MONTHLY:
                $duration = UpgradePlan::PERIODICITY_MONTHLY_DURATION;
                break;
            case UpgradePlan::PERIODICITY_YEARLY:
                $duration = UpgradePlan::PERIODICITY_YEARLY_DURATION;
                break;
        }
        if ($duration > 0 && $fromDate instanceof DateTime) {
            $this->billingPlanEndAt = $fromDate->add(new DateInterval(sprintf('P%dM', $duration)));
        }

        return $this;
    }

    /**
     * Set metaTitle.
     *
     * @param string $metaTitle
     *
     * @return User
     */
    public function setMetaTitle($metaTitle)
    {
        $this->metaTitle = $metaTitle;

        return $this;
    }

    /**
     * Get metaTitle.
     *
     * @return string
     */
    public function getMetaTitle()
    {
        return $this->metaTitle;
    }

    /**
     * Set metaDescription.
     *
     * @param string $metaDescription
     *
     * @return User
     */
    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription = $metaDescription;

        return $this;
    }

    /**
     * Get metaDescription.
     *
     * @return string
     */
    public function getMetaDescription()
    {
        return $this->metaDescription;
    }

    /**
     * Set metaKeywords.
     *
     * @param string $metaKeywords
     *
     * @return User
     */
    public function setMetaKeywords($metaKeywords)
    {
        $this->metaKeywords = $metaKeywords;

        return $this;
    }

    /**
     * Get metaKeywords.
     *
     * @return string
     */
    public function getMetaKeywords()
    {
        return $this->metaKeywords;
    }

    /**
     * Set createdAt.
     *
     * @param DateTime $createdAt
     *
     * @return User
     */
    public function setCreatedAt($createdAt)
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * Get createdAt.
     *
     * @return DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * Set updatedAt.
     *
     * @param DateTime $updatedAt
     *
     * @return User
     */
    public function setUpdatedAt($updatedAt)
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * Get updatedAt.
     *
     * @return DateTime
     */
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    /**
     * Add wsdl.
     *
     * @param Wsdl $wsdl
     *
     * @return User
     */
    public function addWsdl(Wsdl $wsdl)
    {
        $this->wsdls[] = $wsdl;

        return $this;
    }

    /**
     * Remove wsdl.
     *
     * @param Wsdl $wsdl
     */
    public function removeWsdl(Wsdl $wsdl)
    {
        $this->wsdls->removeElement($wsdl);
    }

    /**
     * Get wsdls.
     *
     * @return Collection
     */
    public function getWsdls()
    {
        return $this->filterSpecialCollection('wsdls', $this->wsdls, Criteria::create()->where(Criteria::expr()->neq(Wsdl::$deleteFieldName, Wsdl::$toBeDeleted))->orderBy([
            'name' => 'ASC',
        ]));
    }

    /**
     * Set optin.
     *
     * @param bool $optin
     *
     * @return User
     */
    public function setOptin($optin)
    {
        $this->optin = $optin;

        return $this;
    }

    /**
     * Get optin.
     *
     * @return bool
     */
    public function getOptin()
    {
        return $this->optin;
    }

    /**
     * Set name.
     *
     * @param string $name
     *
     * @return User
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name.
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Add email.
     *
     * @param Email $email
     *
     * @return User
     */
    public function addEmail(Email $email)
    {
        $this->emails[] = $email;

        return $this;
    }

    /**
     * Remove email.
     *
     * @param Email $email
     */
    public function removeEmail(Email $email)
    {
        $this->emails->removeElement($email);
    }

    /**
     * Get emails.
     *
     * @return Collection
     */
    public function getEmails()
    {
        return $this->emails;
    }

    /**
     * Set billingAddress.
     *
     * @param string $billingAddress
     *
     * @return User
     */
    public function setBillingAddress($billingAddress)
    {
        $this->billingAddress = $billingAddress;

        return $this;
    }

    /**
     * Get billingAddress.
     *
     * @return string
     */
    public function getBillingAddress()
    {
        return $this->billingAddress;
    }

    /**
     * Set billingZip.
     *
     * @param string $billingZip
     *
     * @return User
     */
    public function setBillingZip($billingZip)
    {
        $this->billingZip = $billingZip;

        return $this;
    }

    /**
     * Get billingZip.
     *
     * @return string
     */
    public function getBillingZip()
    {
        return $this->billingZip;
    }

    /**
     * Set billingCity.
     *
     * @param string $billingCity
     *
     * @return User
     */
    public function setBillingCity($billingCity)
    {
        $this->billingCity = $billingCity;

        return $this;
    }

    /**
     * Get billingCity.
     *
     * @return string
     */
    public function getBillingCity()
    {
        return $this->billingCity;
    }

    /**
     * Set billingCountry.
     *
     * @param string $billingCountry
     *
     * @return User
     */
    public function setBillingCountry($billingCountry)
    {
        $this->billingCountry = $billingCountry;

        return $this;
    }

    /**
     * Get billingCountry.
     *
     * @return string
     */
    public function getBillingCountry()
    {
        return $this->billingCountry;
    }

    /**
     * Set billingMethod.
     *
     * @param string $billingMethod
     *
     * @return User
     */
    public function setBillingMethod($billingMethod)
    {
        $this->billingMethod = $billingMethod;

        return $this;
    }

    /**
     * Get billingMethod.
     *
     * @return string
     */
    public function getBillingMethod()
    {
        return $this->billingMethod;
    }

    /**
     * Set billingPlan.
     *
     * @param int $billingPlan
     *
     * @return User
     */
    public function setBillingPlan($billingPlan)
    {
        $this->billingPlan = $billingPlan;

        return $this;
    }

    /**
     * Get billingPlan.
     *
     * @return int
     */
    public function getBillingPlan()
    {
        return $this->billingPlan;
    }

    /**
     * Set billingPeriodicity.
     *
     * @param string $billingPeriodicity
     *
     * @return User
     */
    public function setBillingPeriodicity($billingPeriodicity)
    {
        $this->billingPeriodicity = $billingPeriodicity;

        return $this;
    }

    /**
     * Get billingPeriodicity.
     *
     * @return string
     */
    public function getBillingPeriodicity()
    {
        return $this->billingPeriodicity;
    }

    /**
     * Set stripeCustomerId.
     *
     * @param string $stripeCustomerId
     *
     * @return User
     */
    public function setStripeCustomerId($stripeCustomerId)
    {
        $this->stripeCustomerId = $stripeCustomerId;

        return $this;
    }

    /**
     * Get stripeCustomerId.
     *
     * @return string
     */
    public function getStripeCustomerId()
    {
        return $this->stripeCustomerId;
    }

    /**
     * Set billingPlanIsPaid.
     *
     * @param bool $billingPlanIsPaid
     *
     * @return User
     */
    public function setBillingPlanIsPaid($billingPlanIsPaid)
    {
        $this->billingPlanIsPaid = $billingPlanIsPaid;

        return $this;
    }

    /**
     * Get billingPlanIsPaid.
     *
     * @return bool
     */
    public function getBillingPlanIsPaid()
    {
        return $this->billingPlanIsPaid;
    }

    /**
     * Add invoice.
     *
     * @param Invoice $invoice
     *
     * @return User
     */
    public function addInvoice(Invoice $invoice)
    {
        $this->invoices[] = $invoice;

        return $this;
    }

    /**
     * Remove invoice.
     *
     * @param Invoice $invoice
     */
    public function removeInvoice(Invoice $invoice)
    {
        $this->invoices->removeElement($invoice);
    }

    /**
     * Get invoices.
     *
     * @return Collection
     */
    public function getInvoices()
    {
        return $this->invoices;
    }

    /**
     * Set billingPlanToken.
     *
     * @param string $billingPlanToken
     *
     * @return User
     */
    public function setBillingPlanToken($billingPlanToken)
    {
        $this->billingPlanToken = $billingPlanToken;

        return $this;
    }

    /**
     * Get billingPlanToken.
     *
     * @return string
     */
    public function getBillingPlanToken()
    {
        return $this->billingPlanToken;
    }

    /**
     * Set payPalCustomerId.
     *
     * @param string $payPalCustomerId
     *
     * @return User
     */
    public function setPayPalCustomerId($payPalCustomerId)
    {
        $this->payPalCustomerId = $payPalCustomerId;

        return $this;
    }

    /**
     * Get payPalCustomerId.
     *
     * @return string
     */
    public function getPayPalCustomerId()
    {
        return $this->payPalCustomerId;
    }

    /**
     * Set billingPlanEndAt.
     *
     * @param DateTime $billingPlanEndAt
     *
     * @return User
     */
    public function setBillingPlanEndAt($billingPlanEndAt)
    {
        $this->billingPlanEndAt = $billingPlanEndAt;

        return $this;
    }

    /**
     * Get billingPlanEndAt.
     *
     * @return DateTime
     */
    public function getBillingPlanEndAt()
    {
        return $this->billingPlanEndAt;
    }

    /**
     * Add feedback.
     *
     * @param Feedback $feedback
     *
     * @return User
     */
    public function addFeedback(Feedback $feedback)
    {
        $this->feedbacks[] = $feedback;

        return $this;
    }

    /**
     * Remove feedback.
     *
     * @param Feedback $feedback
     */
    public function removeFeedback(Feedback $feedback)
    {
        $this->feedbacks->removeElement($feedback);
    }

    /**
     * Get feedbacks.
     *
     * @return Collection
     */
    public function getFeedbacks()
    {
        return $this->feedbacks;
    }
}
