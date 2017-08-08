<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="AppBundle\Repository\EmailRepository")
 * @ORM\Table(name="feedback")
 * @ORM\HasLifecycleCallbacks()
 */
class Feedback extends Entity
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
     * @ORM\ManyToOne(inversedBy="feedbacks", targetEntity="User")
     * @ORM\JoinColumn(name="userId", referencedColumnName="id", onDelete="cascade", nullable=true)
     */
    private $user;
    /**
     * @var string $subject
     *
     * @ORM\Column(type="string")
     */
    private $subject;
    /**
     * @var string $comment
     *
     * @ORM\Column(type="text")
     */
    private $comment;
    /**
     * @var string $referer
     *
     * @ORM\Column(type="string", nullable=true)
     */
    private $referer;
    /**
     * @var string $type
     *
     * @ORM\Column(type="string", options={"default":"feedback"})
     */
    private $type;
    /**
     * @return string
     */
    public function __toString()
    {
        return $this->subject;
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
     * Set subject
     *
     * @param string $subject
     *
     * @return Feedback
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
     * Set comment
     *
     * @param string $comment
     *
     * @return Feedback
     */
    public function setComment($comment)
    {
        $this->comment = $comment;
        return $this;
    }
    /**
     * Get comment
     *
     * @return string
     */
    public function getComment()
    {
        return $this->comment;
    }
    /**
     * Set referer
     *
     * @param string $referer
     *
     * @return Feedback
     */
    public function setReferer($referer)
    {
        $this->referer = $referer;
        return $this;
    }
    /**
     * Get referer
     *
     * @return string
     */
    public function getReferer()
    {
        return $this->referer;
    }
    /**
     * Set toDelete
     *
     * @param boolean $toDelete
     *
     * @return Feedback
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
     * @return Feedback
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
     * @return Feedback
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
     * @param User $user
     *
     * @return Feedback
     */
    public function setUser(User $user = null)
    {
        $this->user = $user;
        return $this;
    }
    /**
     * Get user
     *
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }
    /**
     * @return the $type
     */
    public function getType()
    {
        return $this->type;
    }
    /**
     * @param string $type
     *
     * @return Feedback
     */
    public function setType($type)
    {
        $this->type = $type;
        return $this;
    }
}
