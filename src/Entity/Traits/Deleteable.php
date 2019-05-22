<?php

namespace App\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;

trait Deleteable
{
    /**
     * Field name used to mark entity to be deleted.
     *
     * @var string
     */
    public static $deleteFieldName = 'toDelete';
    /**
     * Value to use to identify entity htat has not to be deleted.
     *
     * @var int
     */
    public static $notToBeDeleted = 0;
    /**
     * Value to use to mark the entity as to be deleted.
     *
     * @var int
     */
    public static $toBeDeleted = 1;
    /**
     * @var bool
     * @ORM\Column(type="boolean", options={"default":0})
     */
    public $toDelete = 0;
}
