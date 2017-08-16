<?php

namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="AppBundle\Repository\WsdlPackageRepository")
 * @ORM\Table(name="wsdlPackage")
 * @ORM\HasLifecycleCallbacks()
 */
class WsdlPackage
{
    use Traits\SeoIndexable, Traits\Timestampable, Traits\HavingOptions, Traits\Deleteable;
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
    protected $id;
    /**
     * @var string $name
     * @ORM\Column(type="string", length=100)
     */
    protected $name = '';
    /**
     * @var integer $state
     * @ORM\Column(type="integer", options={"default":-1})
     */
    protected $state = self::STATE_WAITING;
    /**
     * @var string $trace
     * @ORM\Column(type="text", nullable=true)
     */
    protected $trace;
    /**
     * @var \DateTime $generationStartedAt
     * @ORM\Column(type="datetime", nullable=true)
     */
    protected $generationStartedAt;
    /**
     * @var \DateTime $generationEndedAt
     * @ORM\Column(type="datetime", nullable=true)
     */
    protected $generationEndedAt;
    /**
     * @var float $generationDuration
     * @ORM\Column(type="float", nullable=true, options={"default":-1})
     */
    protected $generationDuration;
    /**
     * @var int $generatedFiles
     * @ORM\Column(type="integer", nullable=true, options={"default":-1})
     */
    protected $generatedFiles;
    /**
     * @var int $generatedFolders
     * @ORM\Column(type="integer", nullable=true, options={"default":-1})
     */
    protected $generatedFolders;
    /**
     * @var int $generatedFolders
     * @ORM\Column(type="integer", nullable=true, options={"default":-1})
     */
    protected $generatedLines;
    /**
     * @var int $generatedSize
     * @ORM\Column(type="string", length=10, nullable=true, options={"default":""})
     */
    protected $generatedSize;
    /**
     * @var WsdlVersion $wsdlVersion
     * @ORM\ManyToOne(inversedBy="packages", targetEntity="\AppBundle\Entity\WsdlVersion")
     * @ORM\JoinColumn(name="wsdlVersionId", referencedColumnName="id", onDelete="cascade")
     */
    protected $wsdlVersion;
    /**
     * @var int $downloadCount
     * @ORM\Column(type="integer", nullable=true, options={"default":0})
     */
    protected $downloadCount = 0;
    /**
     * @var \DateTime $docGenerationStartedAt
     * @ORM\Column(type="datetime", nullable=true)
     */
    protected $docGenerationStartedAt;
    /**
     * @var \DateTime $docGenerationEndedAt
     * @ORM\Column(type="datetime", nullable=true)
     */
    protected $docGenerationEndedAt;
    /**
     * @var float $docGenerationDuration
     * @ORM\Column(type="float", nullable=true, options={"default":-1})
     */
    protected $docGenerationDuration;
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
     * @return boolean
     */
    public function isGenerated()
    {
        return $this->state === self::STATE_GENERATED;
    }
    /**
     * @return boolean
     */
    public function isBeingGenerated()
    {
        return $this->state === self::STATE_GENERATING;
    }
    /**
     * @return boolean
     */
    public function isOnError()
    {
        return $this->state === self::STATE_ON_ERROR;
    }
    /**
     * @return boolean
     */
    public function isPublic()
    {
        return $this->getWsdlVersion()->getWsdl()->isPublic();
    }
    /**
     * @return string
     */
    public function getStateBadgeClass()
    {
        $class = '';
        switch ($this->state) {
            case self::STATE_GENERATED:
                $class = 'success';
                break;
            case self::STATE_GENERATING:
                $class = 'info';
                break;
            case self::STATE_ON_ERROR:
                $class = 'danger';
                break;
            case self::STATE_WAITING:
                $class = 'warning';
                break;
        }
        return $class;
    }
    /**
     * @return string
     */
    public function getStateTranslation()
    {
        $translation = '';
        switch ($this->state) {
            case self::STATE_GENERATED:
                $translation = 'package.state.generated';
                break;
            case self::STATE_GENERATING:
                $translation = 'package.state.generating';
                break;
            case self::STATE_ON_ERROR:
                $translation = 'package.state.on_error';
                break;
            case self::STATE_WAITING:
                $translation = 'package.state.waiting';
                break;
        }
        return $translation;
    }
    /**
     * @return boolean
     */
    public function canBeDeleted()
    {
        return !$this->isBeingGenerated();
    }
    /**
     * @return WsdlPackage
     */
    public function __clone()
    {
        return $this->setCreatedAt(new \DateTime())
            ->setUpdatedAt(null)
            ->setGeneratedFiles(0)
            ->setGeneratedFolders(0)
            ->setGeneratedLines(0)
            ->setGeneratedSize('')
            ->setGenerationDuration(0)
            ->setGenerationEndedAt(null)
            ->setGenerationStartedAt(null)
            ->setDownloadCount(0)
            ->setState(WsdlPackage::STATE_WAITING)
            ->setToDelete(self::$notToBeDeleted);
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
     * Set generationDuration
     *
     * @param float $generationDuration
     *
     * @return WsdlPackage
     */
    public function setGenerationDuration($generationDuration)
    {
        $this->generationDuration = $generationDuration;
        return $this;
    }
    /**
     * Get generationDuration
     *
     * @return float
     */
    public function getGenerationDuration()
    {
        return $this->generationDuration;
    }
    /**
     * Set generatedFiles
     *
     * @param integer $generatedFiles
     *
     * @return WsdlPackage
     */
    public function setGeneratedFiles($generatedFiles)
    {
        $this->generatedFiles = $generatedFiles;
        return $this;
    }
    /**
     * Get generatedFiles
     *
     * @return integer
     */
    public function getGeneratedFiles()
    {
        return $this->generatedFiles;
    }
    /**
     * Set generatedFolders
     *
     * @param integer $generatedFolders
     *
     * @return WsdlPackage
     */
    public function setGeneratedFolders($generatedFolders)
    {
        $this->generatedFolders = $generatedFolders;
        return $this;
    }
    /**
     * Get generatedFolders
     *
     * @return integer
     */
    public function getGeneratedFolders()
    {
        return $this->generatedFolders;
    }
    /**
     * Set generatedLines
     *
     * @param integer $generatedLines
     *
     * @return WsdlPackage
     */
    public function setGeneratedLines($generatedLines)
    {
        $this->generatedLines = $generatedLines;
        return $this;
    }
    /**
     * Get generatedLines
     *
     * @return integer
     */
    public function getGeneratedLines()
    {
        return $this->generatedLines;
    }
    /**
     * Set generationStartedAt
     *
     * @param \DateTime $generationStartedAt
     *
     * @return WsdlPackage
     */
    public function setGenerationStartedAt($generationStartedAt)
    {
        $this->generationStartedAt = $generationStartedAt;
        return $this;
    }
    /**
     * Get generationStartedAt
     *
     * @return \DateTime
     */
    public function getGenerationStartedAt()
    {
        return $this->generationStartedAt;
    }
    /**
     * Set generationEndedAt
     *
     * @param \DateTime $generationEndedAt
     *
     * @return WsdlPackage
     */
    public function setGenerationEndedAt($generationEndedAt)
    {
        $this->generationEndedAt = $generationEndedAt;
        return $this;
    }
    /**
     * Get generationEndedAt
     *
     * @return \DateTime
     */
    public function getGenerationEndedAt()
    {
        return $this->generationEndedAt;
    }
    /**
     * Set generatedSize
     *
     * @param float $generatedSize
     *
     * @return WsdlPackage
     */
    public function setGeneratedSize($generatedSize)
    {
        $this->generatedSize = $generatedSize;
        return $this;
    }
    /**
     * Get generatedSize
     *
     * @return float
     */
    public function getGeneratedSize()
    {
        return $this->generatedSize;
    }
    /**
     * Set toDelete
     *
     * @param boolean $toDelete
     *
     * @return WsdlPackage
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
    /**
     * Set downloadCount
     *
     * @param integer $downloadCount
     *
     * @return WsdlPackage
     */
    public function setDownloadCount($downloadCount)
    {
        $this->downloadCount = $downloadCount;
        return $this;
    }
    /**
     * Get downloadCount
     *
     * @return integer
     */
    public function getDownloadCount()
    {
        return $this->downloadCount;
    }
    /**
     * @return the $docGenerationStartedAt
     */
    public function getDocGenerationStartedAt()
    {
        return $this->docGenerationStartedAt;
    }
    /**
     * @param \DateTime $docGenerationStartedAt
     * @return WsdlPackage
     */
    public function setDocGenerationStartedAt($docGenerationStartedAt)
    {
        $this->docGenerationStartedAt = $docGenerationStartedAt;
        return $this;
    }
    /**
     * @return the $docGenerationEndedAt
     */
    public function getDocGenerationEndedAt()
    {
        return $this->docGenerationEndedAt;
    }
    /**
     * @param \DateTime $docGenerationEndedAt
     * @return WsdlPackage
     */
    public function setDocGenerationEndedAt($docGenerationEndedAt)
    {
        $this->docGenerationEndedAt = $docGenerationEndedAt;
        return $this;
    }
    /**
     * @return the $docGenerationDuration
     */
    public function getDocGenerationDuration()
    {
        return $this->docGenerationDuration;
    }
    /**
     * @param number $docGenerationDuration
     * @return WsdlPackage
     */
    public function setDocGenerationDuration($docGenerationDuration)
    {
        $this->docGenerationDuration = $docGenerationDuration;
        return $this;
    }
}
