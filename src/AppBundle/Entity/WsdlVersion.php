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
     * @ORM\ManyToOne(inversedBy="versions", targetEntity="Wsdl")
     * @ORM\JoinColumn(name="wsdlId", referencedColumnName="id")
     */
    private $wsdl;
    /**
     * @var ArrayCollection $packages
     *
     * @ORM\OneToMany(targetEntity="WsdlPackage", mappedBy="WsdlVersion")
     */
    private $packages;
}
