<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use FOS\UserBundle\Model\User as FOSUSer;
use EmailChecker\Constraints as EmailCheckerAssert;

/**
 * @ORM\Entity
 * @ORM\Table(name="user")
 * @ORM\HasLifecycleCallbacks()
 */
class User extends FOSUSer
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
     * @EmailCheckerAssert\NotThrowawayEmail
     * @var string
     */
    protected $email;
    /**
     * @var boolean $optin
     *
     * @ORM\Column(type="boolean", nullable=true, options={"default":0})
     */
    private $optin;
    /**
     * @var string $name
     *
     * @ORM\Column(type="string", nullable=true, options={"default":""})
     */
    private $name;
    /**
     * @var string $currentPassword
     * used for form
     */
    public $currentPassword;
    /**
     * @var ArrayCollection $wsdls
     *
     * @ORM\OneToMany(targetEntity="\AppBundle\Entity\Wsdl", mappedBy="user")
     */
    private $wsdls;
    /**
     * @var ArrayCollection $wsdlVersions
     *
     * @ORM\OneToMany(targetEntity="\AppBundle\Entity\WsdlVersion", mappedBy="user")
     */
    private $wsdlVersions;
    public function __construct()
    {
        parent::__construct();
        $this->wsdls = new ArrayCollection();
        $this->wsdlVersions = new ArrayCollection();
    }
    /**
     * @ORM\PrePersist
     */
    public function setMeta()
    {
        $this->metaTitle = $this->username;
        $this->metaDescription = $this->username;
        $this->metaKeywords = $this->username;
    }
    /**
     * @return string
     */
    public function getFullName()
    {
        return empty($this->name) ? $this->username : $this->name;
    }
    /**
     * Set metaTitle
     *
     * @param string $metaTitle
     *
     * @return User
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
     * @return User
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
     * @return User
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
     * @return User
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
     * @return User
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
     * Add wsdl
     *
     * @param \AppBundle\Entity\Wsdl $wsdl
     *
     * @return User
     */
    public function addWsdl(\AppBundle\Entity\Wsdl $wsdl)
    {
        $this->wsdls[] = $wsdl;
        return $this;
    }
    /**
     * Remove wsdl
     *
     * @param \AppBundle\Entity\Wsdl $wsdl
     */
    public function removeWsdl(\AppBundle\Entity\Wsdl $wsdl)
    {
        $this->wsdls->removeElement($wsdl);
    }
    /**
     * Get wsdls
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getWsdls()
    {
        return $this->wsdls;
    }
    /**
     * Set optin
     *
     * @param boolean $optin
     *
     * @return User
     */
    public function setOptin($optin)
    {
        $this->optin = $optin;
        return $this;
    }
    /**
     * Get optin
     *
     * @return boolean
     */
    public function getOptin()
    {
        return $this->optin;
    }
    /**
     * Set name
     *
     * @param string $name
     *
     * @return User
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
     * Add wsdlVersion
     *
     * @param \AppBundle\Entity\WsdlVersion $wsdlVersion
     *
     * @return User
     */
    public function addWsdlVersion(\AppBundle\Entity\WsdlVersion $wsdlVersion)
    {
        $this->wsdlVersions[] = $wsdlVersion;

        return $this;
    }

    /**
     * Remove wsdlVersion
     *
     * @param \AppBundle\Entity\WsdlVersion $wsdlVersion
     */
    public function removeWsdlVersion(\AppBundle\Entity\WsdlVersion $wsdlVersion)
    {
        $this->wsdlVersions->removeElement($wsdlVersion);
    }

    /**
     * Get wsdlVersions
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getWsdlVersions()
    {
        return $this->wsdlVersions;
    }
}
