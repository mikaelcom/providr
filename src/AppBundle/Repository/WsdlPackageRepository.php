<?php
namespace AppBundle\Repository;

use Doctrine\ORM\EntityRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class WsdlPackageRepository extends EntityRepository
{
    public function findLatestOneByVersion($version, $throwNotFoundException = true)
    {
        $package = $this->createQueryBuilder('p')
            ->where('p.wsdlVersion = :version')
            ->setParameter('version', $version)
            ->setMaxResults(1)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getOneOrNullResult();
        if (!$package && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }
        return $package;
    }
}
