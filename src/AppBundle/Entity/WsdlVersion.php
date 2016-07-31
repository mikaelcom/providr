<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Criteria;

/**
 * @ORM\Entity
 * @ORM\Table(name="wsdlVersion")
 * @ORM\HasLifecycleCallbacks()
 * @ORM\Entity(repositoryClass="AppBundle\Repository\WsdlVersionRepository")
 */
class WsdlVersion
{
    use Traits\SeoIndexable, Traits\Timestampable, Traits\HavingOptions, Traits\ArrayUtility, Traits\Deleteable;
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
     * @var int $number
     * @ORM\Column(type="integer")
     */
    private $number;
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
     * @var Wsdl $wsdl
     *
     * @ORM\ManyToOne(inversedBy="versions", targetEntity="\AppBundle\Entity\Wsdl")
     * @ORM\JoinColumn(name="wsdlId", referencedColumnName="id", onDelete="cascade")
     */
    private $wsdl;
    /**
     * @var ArrayCollection $packages
     *
     * @ORM\OneToMany(targetEntity="\AppBundle\Entity\WsdlPackage", mappedBy="wsdlVersion")
     * @ORM\OrderBy({"createdAt" = "DESC"})
     */
    private $packages;
    /**
     * @ORM\PrePersist
     */
    public function setMeta()
    {
        $this->metaTitle = $this->name;
        $this->metaDescription = $this->name;
        $this->metaKeywords = $this->name;
    }
    public function displayName($packageName, $index)
    {
        return sprintf('%s #%s', $packageName, $index);
    }
    /**
     * @return WsdlPackage
     */
    public function hydrateWsdlPackage()
    {
        $wsdlPackage = new WsdlPackage();
        return $wsdlPackage->setName($this->name)
            ->setWsdlVersion($this)
            ->setNumber(1)
            ->setOptions($this->options)
            ->setState(WsdlPackage::STATE_WAITING);
    }
    /**
     * @return NULL|WsdlPackage
     */
    public function getFirstPackage()
    {
        return $this->getLast($this->getPackages());
    }
    /**
     * @return NULL|WsdlPackage
     */
    public function getLastPackage()
    {
        return $this->getFirst($this->getPackages());
    }
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->packages = new ArrayCollection();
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
     * @return WsdlVersion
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
     * @return WsdlVersion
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
     * @return WsdlVersion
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
     * @return WsdlVersion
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
     * Set createdAt
     *
     * @param \DateTime $createdAt
     *
     * @return WsdlVersion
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
     * @return WsdlVersion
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
     * Set wsdl
     *
     * @param \AppBundle\Entity\Wsdl $wsdl
     *
     * @return WsdlVersion
     */
    public function setWsdl(\AppBundle\Entity\Wsdl $wsdl = null)
    {
        $this->wsdl = $wsdl;
        return $this;
    }
    /**
     * Get wsdl
     *
     * @return \AppBundle\Entity\Wsdl
     */
    public function getWsdl()
    {
        return $this->wsdl;
    }
    /**
     * Add package
     *
     * @param \AppBundle\Entity\WsdlPackage $package
     *
     * @return WsdlVersion
     */
    public function addPackage(\AppBundle\Entity\WsdlPackage $package)
    {
        $this->packages[] = $package;
        return $this;
    }
    /**
     * Remove package
     *
     * @param \AppBundle\Entity\WsdlPackage $package
     */
    public function removePackage(\AppBundle\Entity\WsdlPackage $package)
    {
        $this->packages->removeElement($package);
    }
    /**
     * Get packages
     *
     * @return WsdlPackage[]
     */
    public function getPackages()
    {
        return $this->packages->matching(Criteria::create()->where(Criteria::expr()->neq(WsdlPackage::$deleteFieldName, WsdlPackage::$toBeDeleted)));
    }
    /**
     * Set file
     *
     * @param string $file
     *
     * @return WsdlVersion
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
    /**
     * Set metaTitle
     *
     * @param string $metaTitle
     *
     * @return WsdlVersion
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
     * @return WsdlVersion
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
     * @return WsdlVersion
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
     * Set number
     *
     * @param integer $number
     *
     * @return WsdlVersion
     */
    public function setNumber($number)
    {
        $this->number = $number;
        return $this;
    }
    /**
     * Get number
     *
     * @return integer
     */
    public function getNumber()
    {
        return $this->number;
    }
    /**
     * Set toDelete
     *
     * @param boolean $toDelete
     *
     * @return WsdlVersion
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
}
