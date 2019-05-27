<?php

namespace App\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;

trait SeoIndexable
{
    /**
     * @var string
     *
     * @ORM\Column(type="string", length=255)
     */
    private $metaTitle;
    /**
     * @var string
     *
     * @ORM\Column(type="string", length=255)
     */
    private $metaDescription;
    /**
     * @var string
     *
     * @ORM\Column(type="string", length=255)
     */
    private $metaKeywords;
}
