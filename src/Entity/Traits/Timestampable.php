<?php

namespace App\Entity\Traits;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\HasLifecycleCallbacks()
 */
trait Timestampable
{
    /**
     * @var DateTime
     *
     * @ORM\Column(type="datetime")
     */
    protected $createdAt;
    /**
     * @var DateTime
     *
     * @ORM\Column(type="datetime", nullable=true, options={"default":null})
     */
    protected $updatedAt;

    /**
     * @ORM\PrePersist
     */
    public function setCreatedAtOnPrePersist()
    {
        $this->createdAt = new DateTime();
    }

    /**
     * @ORM\PreUpdate()
     */
    public function setUpdatedAtOnPreUpdate()
    {
        $this->updatedAt = new DateTime();
    }
}
