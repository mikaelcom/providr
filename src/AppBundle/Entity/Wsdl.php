<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Entity
 * @ORM\Table(name="wsdl")
 */
class Wsdl
{
    use Traits\SeoIndexable, Traits\Timestampable;
    /**
     * @var int $id
     *
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;
    /**
     * @var string $name
     *
     * @ORM\Column(type="string", length=100)
     */
    protected $name;
    /**
     * @var string $uri
     *
     * @ORM\Column(type="string", length=1024)
     */
    protected $uri;
    /**
     * @var string $contentMd5
     *
     * @ORM\Column(type="text")
     */
    protected $content;
    /**
     * Used in order to ensure unicity
     * @var string $contentMd5
     *
     * @ORM\Column(type="string", length=255)
     */
    protected $contentMd5;
    /**
     * @var Wsdl $wsdl
     *
     * @ORM\ManyToOne(inversedBy="wsdls", targetEntity="User")
     * @ORM\JoinColumn(name="userId", referencedColumnName="id")
     */
    private $user;
    /**
     * @var ArrayCollection $versions
     *
     * @ORM\OneToMany(targetEntity="WsdlVersion", mappedBy="Wsdl")
     */
    private $versions;
}
