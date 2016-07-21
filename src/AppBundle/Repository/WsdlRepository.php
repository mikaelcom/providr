<?php
namespace AppBundle\Repository;

use Doctrine\ORM\EntityRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class WsdlRepository extends EntityRepository
{
    public function findOneByIdAndUser($id, $user, $throwNotFoundException = true)
    {
        $wsdl = $this->createQueryBuilder('w')
            ->where('w.id = :id')
            ->andWhere('w.user = :user')
            ->setParameter('id', $id)
            ->setParameter('user', $user)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$wsdl && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }
        return $wsdl;
    }
}
