<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Entity
 * @ORM\Table(name="wsdl")
 * @ORM\HasLifecycleCallbacks()
 * @ORM\Entity(repositoryClass="AppBundle\Repository\WsdlRepository")
 */
class Wsdl
{
    use Traits\SeoIndexable, Traits\Timestampable, Traits\HavingOptions, Traits\ArrayUtility;
    /**
     * @var int $id
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;
    /**
     * @var string $name
     * @ORM\Column(type="string", length=100)
     */
    private $name;
    /**
     * @var string $uri
     * @ORM\Column(type="string", length=1024, nullable=true)
     */
    private $uri;
    /**
     * @var string $contentMd5
     * @ORM\Column(type="text", nullable=true)
     */
    private $content;
    /**
     * @var string $file
     * @ORM\Column(type="text", nullable=true)
     */
    private $file;
    /**
     * Used in order to ensure unicity
     *
     * @var string $contentMd5
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $contentMd5;
    /**
     * @var bool $updateDetection
     * @ORM\Column(type="boolean")
     */
    private $updateDetection;
    /**
     * @var User $user
     * @ORM\ManyToOne(inversedBy="wsdls", targetEntity="\AppBundle\Entity\User")
     * @ORM\JoinColumn(name="userId", referencedColumnName="id", onDelete="cascade")
     */
    private $user;
    /**
     * @var ArrayCollection $versions
     * @ORM\OneToMany(targetEntity="\AppBundle\Entity\WsdlVersion", mappedBy="wsdl")
     * @ORM\OrderBy({"createdAt" = "DESC"})
     */
    private $versions;
    /**
     * @ORM\PrePersist
     */
    public function setMeta()
    {
        $this->metaTitle = $this->name;
        $this->metaDescription = $this->name;
        $this->metaKeywords = $this->name;
    }
    /**
     * @return WsdlVersion
     */
    public function hydrateWsdlVersion()
    {
        $wsdlVersion = new WsdlVersion();
        $wsdlVersion->setName($this->name)
            ->setWsdl($this)
            ->setNumber(1)
            ->setOptions($this->options);
        if (!empty($this->uri)) {
            $wsdlVersion->setUri($this->uri);
        } elseif (!empty($this->content)) {
            $wsdlVersion->setContent($this->content);
        } elseif (!empty($this->file)) {
            $wsdlVersion->setFile($this->file);
        }
        return $wsdlVersion;
    }
    public function displayName()
    {
        return $this->name;
    }
    /**
     * @return NULL|WsdlVersion
     */
    public function getFirstVersion()
    {
        return $this->getLast(versions);
    }
    /**
     * @return NULL|WsdlVersion
     */
    public function getLastVersion()
    {
        return $this->getFirst($this->versions);
    }
    /**
     * @return bool
     */
    public function canCreateNewVersion()
    {
        return empty($this->uri) && !$this->updateDetection;
    }
    /**
     * @return \Doctrine\Common\Collections\ArrayCollection
     */
    public function getPackages()
    {
        $packages = new ArrayCollection();
        foreach($this->versions as $version) {
            foreach($version->getPackages() as $package) {
                $packages->add($package);
            }
        }
        return $packages;
    }
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->versions = new ArrayCollection();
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
     * Set updateDetection
     *
     * @param boolean $updateDetection
     *
     * @return Wsdl
     */
    public function setUpdateDetection($updateDetection)
    {
        $this->updateDetection = $updateDetection;
        return $this;
    }
    /**
     * Get updateDetection
     *
     * @return boolean
     */
    public function getUpdateDetection()
    {
        return $this->updateDetection;
    }
    /**
     * Set file
     *
     * @param string $file
     *
     * @return Wsdl
     */
    public function setFile($file)
    {
        $this->file = $file;
        return $this;
    }
    /**
     * Get file
     *
     * @return string
     */
    public function getFile()
    {
        return $this->file;
    }
}
