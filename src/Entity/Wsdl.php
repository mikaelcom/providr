<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Criteria;

/**
 * @ORM\Entity(repositoryClass="App\Repository\WsdlRepository")
 * @ORM\Table(name="wsdl")
 * @ORM\HasLifecycleCallbacks()
 */
class Wsdl
{
    use Traits\SeoIndexable;
    use Traits\Timestampable;
    use Traits\HavingOptions;
    use Traits\ArrayUtility;
    use Traits\Deleteable;
    /**
     * Project is public.
     *
     * @var int
     */
    const MODE_PUBLIC = 0;
    /**
     * Project is private.
     *
     * @var int
     */
    const MODE_PRIVATE = 1;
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
     * @var int
     * @ORM\Column(type="integer", options={"default":0})
     */
    protected $mode = self::MODE_PUBLIC;
    /**
     * @var bool
     * @ORM\Column(type="boolean")
     */
    protected $updateDetection;
    /**
     * @var User
     * @ORM\ManyToOne(inversedBy="wsdls", targetEntity="App\Entity\User")
     * @ORM\JoinColumn(name="userId", referencedColumnName="id", onDelete="cascade")
     */
    protected $user;
    /**
     * @var ArrayCollection
     * @ORM\OneToMany(targetEntity="App\Entity\WsdlVersion", mappedBy="wsdl")
     * @ORM\OrderBy({"createdAt" = "DESC"})
     */
    protected $versions;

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
        $wsdlVersion->setName($this->name)->setWsdl($this)->setOptions($this->options);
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

    public function __toString()
    {
        return $this->displayName();
    }

    /**
     * @return WsdlVersion|null
     */
    public function getFirstVersion()
    {
        return $this->getLast($this->getVersions());
    }

    /**
     * @return WsdlVersion|null
     */
    public function getLastVersion()
    {
        return $this->getFirst($this->getVersions());
    }

    /**
     * @return bool
     */
    public function canCreateNewVersion()
    {
        return empty($this->uri) || !$this->updateDetection;
    }

    /**
     * @return ArrayCollection
     */
    public function getPackages()
    {
        $packages = new ArrayCollection();
        foreach ($this->getVersions() as $version) {
            foreach ($version->getPackages() as $package) {
                $packages->add($package);
            }
        }

        return $packages;
    }

    /**
     * @return bool
     */
    public function canBeDeleted()
    {
        $canBeDeleted = true;
        foreach ($this->getVersions() as $version) {
            if ($canBeDeleted && !$version->canBeDeleted()) {
                $canBeDeleted = false;
                break;
            }
        }

        return $canBeDeleted;
    }

    /**
     * @return bool
     */
    public function isPublic()
    {
        return self::MODE_PUBLIC === $this->getMode();
    }

    /**
     * @return bool
     */
    public function isPrivate()
    {
        return self::MODE_PRIVATE === $this->getMode();
    }

    /**
     * @return int[]
     */
    public static function getAvailableModes()
    {
        return [
            self::MODE_PUBLIC,
            self::MODE_PRIVATE,
        ];
    }

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->versions = new ArrayCollection();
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
     * @return Wsdl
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
     * @return Wsdl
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
     * @return Wsdl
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
     * Set metaTitle.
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
     * @return Wsdl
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
     * @return Wsdl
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
     * Set createdAt.
     *
     * @param DateTime $createdAt
     *
     * @return Wsdl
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
     * @return Wsdl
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
     * Set user.
     *
     * @param User $user
     *
     * @return Wsdl
     */
    public function setUser(User $user = null)
    {
        $this->user = $user;

        return $this;
    }

    /**
     * Get user.
     *
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * Add version.
     *
     * @param WsdlVersion $version
     *
     * @return Wsdl
     */
    public function addVersion(WsdlVersion $version)
    {
        $this->versions[] = $version;

        return $this;
    }

    /**
     * Remove version.
     *
     * @param WsdlVersion $version
     */
    public function removeVersion(WsdlVersion $version)
    {
        $this->versions->removeElement($version);
    }

    /**
     * Get versions.
     *
     * @return WsdlVersion[]
     */
    public function getVersions()
    {
        return $this->filterSpecialCollection('versions', $this->versions, Criteria::create()->where(Criteria::expr()->neq(WsdlVersion::$deleteFieldName, WsdlVersion::$toBeDeleted))->orderBy([
            'createdAt' => 'DESC',
        ]));
    }

    /**
     * Set updateDetection.
     *
     * @param bool $updateDetection
     *
     * @return Wsdl
     */
    public function setUpdateDetection($updateDetection)
    {
        $this->updateDetection = $updateDetection;

        return $this;
    }

    /**
     * Get updateDetection.
     *
     * @return bool
     */
    public function getUpdateDetection()
    {
        return $this->updateDetection;
    }

    /**
     * Set file.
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
     * Get file.
     *
     * @return string
     */
    public function getFile()
    {
        return $this->file;
    }

    /**
     * Set mode.
     *
     * @param int $mode
     *
     * @return Wsdl
     */
    public function setMode($mode)
    {
        $this->mode = $mode;

        return $this;
    }

    /**
     * Get mode.
     *
     * @return int
     */
    public function getMode()
    {
        return $this->mode;
    }

    /**
     * Set toDelete.
     *
     * @param bool $toDelete
     *
     * @return Wsdl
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
