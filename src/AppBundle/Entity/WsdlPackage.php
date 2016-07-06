<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="wsdlPackage")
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
     * @var string $options
     *
     * @ORM\Column(type="text")
     */
    private $options;
    /**
     * @var integer $state
     *
     * @ORM\Column(type="integer")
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
     * @ORM\ManyToOne(inversedBy="packages", targetEntity="WsdlVersion")
     * @ORM\JoinColumn(name="wsdlVersionId", referencedColumnName="id")
     */
    private $wsdlVersion;
}
