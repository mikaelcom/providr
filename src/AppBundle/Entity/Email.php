<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use EmailChecker\Constraints as EmailCheckerAssert;

/**
 * @ORM\Entity(repositoryClass="AppBundle\Repository\EmailRepository")
 * @ORM\Table(name="email")
 * @ORM\HasLifecycleCallbacks()
 */
class Email extends Entity
{
    use Traits\Timestampable;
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
     * @ORM\ManyToOne(inversedBy="emails", targetEntity="\AppBundle\Entity\User")
     * @ORM\JoinColumn(name="userId", referencedColumnName="id", onDelete="cascade", nullable=true)
     */
    private $user;
    /**
     * @var string $recipient
     *
     * @ORM\Column(type="string")
     * @Assert\Email()
     * @EmailCheckerAssert\NotThrowawayEmail
     */
    private $recipient;
    /**
     * @var string $subject
     *
     * @ORM\Column(type="string")
     */
    private $subject;
    /**
     * @var string $content
     *
     * @ORM\Column(type="text")
     */
    private $content;
    /**
     * @var datetime $sent
     *
     * @ORM\Column(type="datetime", nullable=true, options={"default":null})
     */
    private $sent;
    /**
     * @return string
     */
    public function __toString()
    {
        return implode(' - ', array(
            $this->getRecipient(),
            $this->getSubject(),
        ));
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
     * Set recipient
     *
     * @param string $recipient
     *
     * @return Email
     */
    public function setRecipient($recipient)
    {
        $this->recipient = $recipient;
        return $this;
    }
    /**
     * Get recipient
     *
     * @return string
     */
    public function getRecipient()
    {
        return $this->recipient;
    }
    /**
     * Set subject
     *
     * @param string $subject
     *
     * @return Email
     */
    public function setSubject($subject)
    {
        $this->subject = $subject;
        return $this;
    }
    /**
     * Get subject
     *
     * @return string
     */
    public function getSubject()
    {
        return $this->subject;
    }
    /**
     * Set content
     *
     * @param string $content
     *
     * @return Email
     */
    public function setContent($content)
    {
        $this->content = $content;
        return $this;
    }
    /**
     * Get content
     *
     * @return string
     */
    public function getContent()
    {
        return $this->content;
    }
    /**
     * Set sent
     *
     * @param \DateTime $sent
     *
     * @return Email
     */
    public function setSent($sent)
    {
        $this->sent = $sent;
        return $this;
    }
    /**
     * Get sent
     *
     * @return \DateTime
     */
    public function getSent()
    {
        return $this->sent;
    }
    /**
     * Set toDelete
     *
     * @param boolean $toDelete
     *
     * @return Email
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
     * @return Email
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
     * @return Email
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
     * @return Email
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
}
