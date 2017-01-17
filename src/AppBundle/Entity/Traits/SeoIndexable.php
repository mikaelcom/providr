<?php

namespace AppBundle\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;

trait SeoIndexable
{
    /**
     * @var string $metaTitle
     *
     * @ORM\Column(type="string", length=255)
     */
    private $metaTitle;
    /**
     * @var string $metaDescription
     *
     * @ORM\Column(type="string", length=255)
     */
    private $metaDescription;
    /**
     * @var string $metaKeywords
     *
     * @ORM\Column(type="string", length=255)
     */
    private $metaKeywords;
}
