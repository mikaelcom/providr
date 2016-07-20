<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @ORM\Entity
 * @ORM\Table(
 *  name="wsdlVersion",
 *  uniqueConstraints={
 *      @ORM\UniqueConstraint(name="unique_version_per_wsdl", columns={"name", "wsdlId"})
 *  })
 */
class WsdlVersion extends Wsdl
{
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
     * @ORM\OneToMany(targetEntity="\AppBundle\Entity\WsdlPackage", mappedBy="WsdlVersion")
     */
    private $packages;
    /**
     * @var User $user
     * @ORM\ManyToOne(inversedBy="wsdlVersions", targetEntity="\AppBundle\Entity\User")
     * @ORM\JoinColumn(name="userId", referencedColumnName="id", onDelete="cascade")
     */
    protected $user;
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
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getPackages()
    {
        return $this->packages;
    }

    /**
     * Set status
     *
     * @param integer $status
     *
     * @return WsdlVersion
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

    /**
     * Set updateDetection
     *
     * @param boolean $updateDetection
     *
     * @return WsdlVersion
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
}
