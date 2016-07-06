<?php
namespace AppBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use FOS\UserBundle\Model\User as FOSUSer;

/**
 * @ORM\Entity
 * @ORM\Table(name="user")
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
     * @var ArrayCollection $wsdls
     *
     * @ORM\OneToMany(targetEntity="Wsdl", mappedBy="User")
     */
    private $wsdls;
}
