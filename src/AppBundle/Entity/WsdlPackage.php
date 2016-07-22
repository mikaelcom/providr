<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="wsdlPackage")
 * @ORM\Entity(repositoryClass="AppBundle\Repository\WsdlPackageRepository")
 */
class WsdlPackage
{
    use Traits\SeoIndexable, Traits\Timestampable;
    const STATE_WAITING = -1;
    const STATE_GENERATING = 0;
    const STATE_GENERATED = 1;
    const STATE_ON_ERROR = 2;
    /**
     * @var int $id
     *
     * @ORM\Column(type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;
    /**
     * @var string $name
     *
     * @ORM\Column(type="string", length=100)
     */
    private $name;
    /**
     * @var int $number
     * @ORM\Column(type="integer")
     */
    private $number;
    /**
     * @var string $options
     *
     * @ORM\Column(type="json_array")
     */
    private $options;
    /**
     * @var integer $state
     *
     * @ORM\Column(type="integer", options={"default":-1})
     */
    private $state;
    /**
     * @var string $trace
     *
     * @ORM\Column(type="text", nullable=true)
     */
    private $trace;
    /**
     * @var WsdlVersion $wsdlVersion
     *
     * @ORM\ManyToOne(inversedBy="packages", targetEntity="\AppBundle\Entity\WsdlVersion")
     * @ORM\JoinColumn(name="wsdlVersionId", referencedColumnName="id", onDelete="cascade")
     */
    private $wsdlVersion;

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
     * @return WsdlPackage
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
     * Set options
     *
     * @param string $options
     *
     * @return WsdlPackage
     */
    public function setOptions($options)
    {
        $this->options = $options;

        return $this;
    }

    /**
     * Get options
     *
     * @return string
     */
    public function getOptions()
    {
        return $this->options;
    }

    /**
     * Set state
     *
     * @param integer $state
     *
     * @return WsdlPackage
     */
    public function setState($state)
    {
        $this->state = $state;

        return $this;
    }

    /**
     * Get state
     *
     * @return integer
     */
    public function getState()
    {
        return $this->state;
    }

    /**
     * Set trace
     *
     * @param string $trace
     *
     * @return WsdlPackage
     */
    public function setTrace($trace)
    {
        $this->trace = $trace;

        return $this;
    }

    /**
     * Get trace
     *
     * @return string
     */
    public function getTrace()
    {
        return $this->trace;
    }

    /**
     * Set metaTitle
     *
     * @param string $metaTitle
     *
     * @return WsdlPackage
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
     * @return WsdlPackage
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
     * @return WsdlPackage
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
     * @return WsdlPackage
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
     * @return WsdlPackage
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
     * Set wsdlVersion
     *
     * @param \AppBundle\Entity\WsdlVersion $wsdlVersion
     *
     * @return WsdlPackage
     */
    public function setWsdlVersion(\AppBundle\Entity\WsdlVersion $wsdlVersion = null)
    {
        $this->wsdlVersion = $wsdlVersion;

        return $this;
    }

    /**
     * Get wsdlVersion
     *
     * @return \AppBundle\Entity\WsdlVersion
     */
    public function getWsdlVersion()
    {
        return $this->wsdlVersion;
    }

    /**
     * Set number
     *
     * @param integer $number
     *
     * @return WsdlPackage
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
}
