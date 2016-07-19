<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Validator\Constraints as Assert;
use AppBundle\Validator\Constraints as Constraints;

/**
 * @ORM\Entity
 * @ORM\Table(name="wsdl")
 */
class Wsdl
{
    const STATUS_NEW = 0;
    const STATUS_GENERATING = 1;
    const STATUS_GENERATED = 2;
    const STATUS_ERROR = 3;
    use Traits\SeoIndexable, Traits\Timestampable;
    /**
     * @var int $id
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;
    /**
     * @var string $name
     * @ORM\Column(type="string", length=100)
     */
    protected $name;
    /**
     * @var string $uri
     * @Assert\Url(message="project.uri")
     * @ORM\Column(type="string", length=1024, nullable=true)
     */
    protected $uri;
    /**
     * On creation only
     * @var string $file
     * @Assert\File(mimeTypes={"application/xml","application/zip"})
     */
    public $file;
    /**
     * @var string $contentMd5
     * @ORM\Column(type="text")
     * @Constraints\Xml
     */
    protected $content;
    /**
     * Used in order to ensure unicity
     *
     * @var string $contentMd5
     * @ORM\Column(type="string", length=255)
     */
    protected $contentMd5;
    /**
     * @var integer $status
     * @ORM\Column(type="integer", options={"default":0})
     */
    protected $status;
    /**
     * @var Wsdl $wsdl
     * @ORM\ManyToOne(inversedBy="wsdls", targetEntity="User")
     * @ORM\JoinColumn(name="userId", referencedColumnName="id", onDelete="cascade")
     */
    private $user;
    /**
     * @var ArrayCollection $versions
     * @ORM\OneToMany(targetEntity="WsdlVersion", mappedBy="wsdl")
     */
    private $versions;
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->versions = new \Doctrine\Common\Collections\ArrayCollection();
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
     * Set name
     *
     * @param string $name
     *
     * @return Wsdl
     */
    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }
    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }
    /**
     * Set uri
     *
     * @param string $uri
     *
     * @return Wsdl
     */
    public function setUri($uri)
    {
        $this->uri = $uri;
        return $this;
    }
    /**
     * Get uri
     *
     * @return string
     */
    public function getUri()
    {
        return $this->uri;
    }
    /**
     * Set content
     *
     * @param string $content
     *
     * @return Wsdl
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
     * Set contentMd5
     *
     * @param string $contentMd5
     *
     * @return Wsdl
     */
    public function setContentMd5($contentMd5)
    {
        $this->contentMd5 = $contentMd5;
        return $this;
    }
    /**
     * Get contentMd5
     *
     * @return string
     */
    public function getContentMd5()
    {
        return $this->contentMd5;
    }
    /**
     * Set metaTitle
     *
     * @param string $metaTitle
     *
     * @return Wsdl
     */
    public function setMetaTitle($metaTitle)
    {
        $this->metaTitle = $metaTitle;
        return $this;
    }
    /**
     * Get metaTitle
     *
     * @return string
     */
    public function getMetaTitle()
    {
        return $this->metaTitle;
    }
    /**
     * Set metaDescription
     *
     * @param string $metaDescription
     *
     * @return Wsdl
     */
    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription = $metaDescription;
        return $this;
    }
    /**
     * Get metaDescription
     *
     * @return string
     */
    public function getMetaDescription()
    {
        return $this->metaDescription;
    }
    /**
     * Set metaKeywords
     *
     * @param string $metaKeywords
     *
     * @return Wsdl
     */
    public function setMetaKeywords($metaKeywords)
    {
        $this->metaKeywords = $metaKeywords;
        return $this;
    }
    /**
     * Get metaKeywords
     *
     * @return string
     */
    public function getMetaKeywords()
    {
        return $this->metaKeywords;
    }
    /**
     * Set createdAt
     *
     * @param \DateTime $createdAt
     *
     * @return Wsdl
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
     * @return Wsdl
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
     * @return Wsdl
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
     * Add version
     *
     * @param \AppBundle\Entity\WsdlVersion $version
     *
     * @return Wsdl
     */
    public function addVersion(\AppBundle\Entity\WsdlVersion $version)
    {
        $this->versions[] = $version;
        return $this;
    }
    /**
     * Remove version
     *
     * @param \AppBundle\Entity\WsdlVersion $version
     */
    public function removeVersion(\AppBundle\Entity\WsdlVersion $version)
    {
        $this->versions->removeElement($version);
    }
    /**
     * Get versions
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getVersions()
    {
        return $this->versions;
    }

    /**
     * Set status
     *
     * @param integer $status
     *
     * @return Wsdl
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
}
