<?php
namespace AppBundle\Repository;

use Doctrine\ORM\EntityRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use AppBundle\Entity\Wsdl;

class WsdlVersionRepository extends EntityRepository
{
    public function findLatestOneByWsdl(Wsdl $wsdl, $throwNotFoundException = true)
    {
        $version = $this->createQueryBuilder('v')
            ->where('v.wsdl = :wsdl')
            ->setParameter('wsdl', $wsdl)
            ->setMaxResults(1)
            ->orderBy('v.createdAt', 'DESC')
            ->getQuery()
            ->getOneOrNullResult();
        if (!$version && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }
        return $version;
    }
}
