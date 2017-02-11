<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="AppBundle\Repository\InvoiceRepository")
 * @ORM\Table(name="invoice",
 *  uniqueConstraints={
 *   @ORM\UniqueConstraint(name="userid_token", columns={"userId", "token"})
 *  }
 * )
 * @ORM\HasLifecycleCallbacks()
 */
class Invoice extends Entity
{
    use Traits\Timestampable;
    /**
     * @var integer
     */
    const STATUS_CREATED = 0;
    /**
     * @var integer
     */
    const STATUS_PAID = 1;
    /**
     * @var integer
     */
    const STATUS_UNPAID = 2;
    /**
     * @var int $id
     *
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;
    /**
     * @var User $user
     * @ORM\ManyToOne(inversedBy="invoices", targetEntity="\AppBundle\Entity\User")
     * @ORM\JoinColumn(name="userId", referencedColumnName="id", onDelete="cascade")
     */
    private $user;
    /**
     * @var string $plan
     *
     * @ORM\Column(type="string", nullable=true)
     */
    private $plan;
    /**
     * @var string $title
     *
     * @ORM\Column(type="string")
     */
    private $title;
    /**
     * @var string $description
     *
     * @ORM\Column(type="text", nullable=true)
     */
    private $description;
    /**
     * Always saved as 500 for 5€ or 5500 for 55.00€
     * @var int $amount
     *
     * @ORM\Column(type="integer")
     */
    private $amount;
    /**
     * @var int $status
     *
     * @ORM\Column(type="smallint", options={"default":0})
     */
    private $status = self::STATUS_CREATED;
    /**
     * External payment platform id
     * @var int $token
     *
     * @ORM\Column(type="string")
     */
    private $token;
    /**
     * @var int $paymentToken
     *
     * @ORM\Column(type="string", nullable=true)
     */
    private $paymentToken;
    /**
     * @var int $paymentMethod
     *
     * @ORM\Column(type="string")
     */
    private $paymentMethod;
    /**
     * @var int $recurringToken
     *
     * @ORM\Column(type="string", nullable=true)
     */
    private $recurringToken;
    /**
     * @return bool
     */
    public function isCreated()
    {
        return $this->status === self::STATUS_CREATED;
    }
    /**
     * @return bool
     */
    public function isPaid()
    {
        return $this->status === self::STATUS_PAID;
    }
    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }
    /**
     * Set plan
     *
     * @param string $plan
     *
     * @return Invoice
     */
    public function setPlan($plan)
    {
        $this->plan = $plan;
        return $this;
    }
    /**
     * Get plan
     *
     * @return string
     */
    public function getPlan()
    {
        return $this->plan;
    }
    /**
     * Set title
     *
     * @param string $title
     *
     * @return Invoice
     */
    public function setTitle($title)
    {
        $this->title = $title;
        return $this;
    }
    /**
     * Get title
     *
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }
    /**
     * Set description
     *
     * @param string $description
     *
     * @return Invoice
     */
    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }
    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }
    /**
     * Set amount
     *
     * @param integer $amount
     *
     * @return Invoice
     */
    public function setAmount($amount)
    {
        $this->amount = $amount;
        return $this;
    }
    /**
     * Get amount
     *
     * @return integer
     */
    public function getAmount()
    {
        return $this->amount;
    }
    /**
     * Set status
     *
     * @param integer $status
     *
     * @return Invoice
     */
    public function setStatus($status)
    {
        $this->status = $status;
        return $this;
    }
    /**
     * Get status
     *
     * @return integer
     */
    public function getStatus()
    {
        return $this->status;
    }
    /**
     * Set paymentToken
     *
     * @param string $paymentToken
     *
     * @return Invoice
     */
    public function setPaymentToken($paymentToken)
    {
        $this->paymentToken = $paymentToken;
        return $this;
    }
    /**
     * Get paymentToken
     *
     * @return string
     */
    public function getPaymentToken()
    {
        return $this->paymentToken;
    }
    /**
     * Set recurringToken
     *
     * @param string $recurringToken
     *
     * @return Invoice
     */
    public function setRecurringToken($recurringToken)
    {
        $this->recurringToken = $recurringToken;
        return $this;
    }
    /**
     * Get recurringToken
     *
     * @return string
     */
    public function getRecurringToken()
    {
        return $this->recurringToken;
    }
    /**
     * Set toDelete
     *
     * @param boolean $toDelete
     *
     * @return Invoice
     */
    public function setToDelete($toDelete)
    {
        $this->toDelete = $toDelete;
        return $this;
    }
    /**
     * Get toDelete
     *
     * @return boolean
     */
    public function getToDelete()
    {
        return $this->toDelete;
    }
    /**
     * Set createdAt
     *
     * @param \DateTime $createdAt
     *
     * @return Invoice
     */
    public function setCreatedAt($createdAt)
    {
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * Get createdAt
     *
     * @return \DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }
    /**
     * Set updatedAt
     *
     * @param \DateTime $updatedAt
     *
     * @return Invoice
     */
    public function setUpdatedAt($updatedAt)
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }
    /**
     * Get updatedAt
     *
     * @return \DateTime
     */
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }
    /**
     * Set user
     *
     * @param \AppBundle\Entity\User $user
     *
     * @return Invoice
     */
    public function setUser(\AppBundle\Entity\User $user = null)
    {
        $this->user = $user;
        return $this;
    }
    /**
     * Get user
     *
     * @return \AppBundle\Entity\User
     */
    public function getUser()
    {
        return $this->user;
    }
    /**
     * Set token
     *
     * @param string $token
     *
     * @return Invoice
     */
    public function setToken($token)
    {
        $this->token = $token;
        return $this;
    }
    /**
     * Get token
     *
     * @return string
     */
    public function getToken()
    {
        return $this->token;
    }
    /**
     * Set paymentMethod
     *
     * @param string $paymentMethod
     *
     * @return Invoice
     */
    public function setPaymentMethod($paymentMethod)
    {
        $this->paymentMethod = $paymentMethod;
        return $this;
    }
    /**
     * Get paymentMethod
     *
     * @return string
     */
    public function getPaymentMethod()
    {
        return $this->paymentMethod;
    }
}
