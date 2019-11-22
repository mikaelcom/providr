<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Criteria;

/**
 * @ORM\Entity(repositoryClass="App\Repository\WsdlVersionRepository")
 * @ORM\Table(name="wsdlVersion")
 * @ORM\HasLifecycleCallbacks()
 */
class WsdlVersion
{
    use Traits\SeoIndexable;
    use Traits\Timestampable;
    use Traits\HavingOptions;
    use Traits\ArrayUtility;
    use Traits\Deleteable;
    /**
     * @var int
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;
    /**
     * @var string
     * @ORM\Column(type="string", length=100)
     */
    protected $name = '';
    /**
     * @var string
     * @ORM\Column(type="string", length=1024, nullable=true)
     */
    protected $uri;
    /**
     * @var string
     * @ORM\Column(type="text", nullable=true)
     */
    protected $content;
    /**
     * @var string
     * @ORM\Column(type="text", nullable=true)
     */
    protected $file;
    /**
     * @var Wsdl
     *
     * @ORM\ManyToOne(inversedBy="versions", targetEntity="App\Entity\Wsdl")
     * @ORM\JoinColumn(name="wsdlId", referencedColumnName="id", onDelete="cascade")
     */
    protected $wsdl;
    /**
     * @var ArrayCollection
     *
     * @ORM\OneToMany(targetEntity="App\Entity\WsdlPackage", mappedBy="wsdlVersion")
     * @ORM\OrderBy({"createdAt" = "DESC"})
     */
    protected $packages;

    /**
     * @ORM\PrePersist
     */
    public function setMeta()
    {
        $this->metaTitle = $this->name;
        $this->metaDescription = $this->name;
        $this->metaKeywords = $this->name;
    }

    public function displayName()
    {
        return $this->name;
    }

    public function __toString()
    {
        return $this->displayName();
    }

    /**
     * @return WsdlPackage
     */
    public function hydrateWsdlPackage()
    {
        $wsdlPackage = new WsdlPackage();

        return $wsdlPackage->setName($this->name)->setWsdlVersion($this)->setOptions($this->options)->setState(WsdlPackage::STATE_WAITING);
    }

    /**
     * @return WsdlPackage|null
     */
    public function getFirstPackage()
    {
        return $this->getLast($this->getPackages());
    }

    /**
     * @return WsdlPackage|null
     */
    public function getLastPackage()
    {
        return $this->getFirst($this->getPackages());
    }

    /**
     * @return bool
     */
    public function canBeDeleted()
    {
        return 0 === $this->filterSpecialCollection('generating_packages', $this->packages, Criteria::create()->where(Criteria::expr()->eq('state', WsdlPackage::STATE_GENERATING)))->count();
    }

    /**
     * @return WsdlVersion
     *
     * @throws \Exception
     */
    public function __clone()
    {
        return $this->setCreatedAt(new DateTime())->setUpdatedAt(null)->setToDelete(self::$notToBeDeleted);
    }

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->packages = new ArrayCollection();
    }

    /**
     * Get id.
     *
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set name.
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
     * Get name.
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set uri.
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
     * Get uri.
     *
     * @return string
     */
    public function getUri()
    {
        return $this->uri;
    }

    /**
     * Set content.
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
     * Get content.
     *
     * @return string
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Set createdAt.
     *
     * @param DateTime $createdAt
     *
     * @return WsdlVersion
     */
    public function setCreatedAt($createdAt)
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * Get createdAt.
     *
     * @return DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * Set updatedAt.
     *
     * @param DateTime $updatedAt
     *
     * @return WsdlVersion
     */
    public function setUpdatedAt($updatedAt)
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * Get updatedAt.
     *
     * @return DateTime
     */
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    /**
     * Set wsdl.
     *
     * @param Wsdl $wsdl
     *
     * @return WsdlVersion
     */
    public function setWsdl(Wsdl $wsdl = null)
    {
        $this->wsdl = $wsdl;

        return $this;
    }

    /**
     * Get wsdl.
     *
     * @return Wsdl
     */
    public function getWsdl()
    {
        return $this->wsdl;
    }

    /**
     * Add package.
     *
     * @param WsdlPackage $package
     *
     * @return WsdlVersion
     */
    public function addPackage(WsdlPackage $package)
    {
        $this->packages[] = $package;

        return $this;
    }

    /**
     * Remove package.
     *
     * @param WsdlPackage $package
     */
    public function removePackage(WsdlPackage $package)
    {
        $this->packages->removeElement($package);
    }

    /**
     * Get packages.
     *
     * @return WsdlPackage[]
     */
    public function getPackages()
    {
        return $this->filterSpecialCollection('packages', $this->packages, Criteria::create()->where(Criteria::expr()->neq(WsdlPackage::$deleteFieldName, WsdlPackage::$toBeDeleted))->orderBy([
            'createdAt' => 'DESC',
        ]));
    }

    /**
     * Set file.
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
     * Get file.
     *
     * @return string
     */
    public function getFile()
    {
        return $this->file;
    }

    /**
     * Set metaTitle.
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
     * Get metaTitle.
     *
     * @return string
     */
    public function getMetaTitle()
    {
        return $this->metaTitle;
    }

    /**
     * Set metaDescription.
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
     * Get metaDescription.
     *
     * @return string
     */
    public function getMetaDescription()
    {
        return $this->metaDescription;
    }

    /**
     * Set metaKeywords.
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
     * Get metaKeywords.
     *
     * @return string
     */
    public function getMetaKeywords()
    {
        return $this->metaKeywords;
    }

    /**
     * Set toDelete.
     *
     * @param bool $toDelete
     *
     * @return WsdlVersion
     */
    public function setToDelete($toDelete)
    {
        $this->toDelete = $toDelete;

        return $this;
    }

    /**
     * Get toDelete.
     *
     * @return bool
     */
    public function getToDelete()
    {
        return $this->toDelete;
    }
}
