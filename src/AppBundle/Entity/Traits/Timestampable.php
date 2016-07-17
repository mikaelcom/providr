<?php
namespace AppBundle\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\HasLifecycleCallbacks()
 */
trait Timestampable
{
    /**
     * @var \DateTime $created
     *
     * @ORM\Column(type="datetime")
     */
    protected $createdAt;
    /**
     * @var \DateTime $updated
     *
     * @ORM\Column(type="datetime", nullable=true, options={"default":null})
     */
    protected $updatedAt;

    /**
     * @ORM\PrePersist
     */
    public function setCreatedAtOnPrePersist()
    {
        $this->createdAt = new \DateTime();
    }

    /**
     * @ORM\PreUpdate()
     */
    public function setCreatedAtOnPreUpdate()
    {
        $this->updatedAt = new \DateTime();
    }
}

