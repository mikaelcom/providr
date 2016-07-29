<?php
namespace AppBundle\Repository;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use AppBundle\Entity\User;
use AppBundle\Entity\Wsdl;

class WsdlRepository extends EntityRepository
{
    /**
     * @param int $wsdlId
     * @return mixed|\Doctrine\DBAL\Driver\Statement|NULL
     */
    public function deleteById($wsdlId)
    {
        return $this->createQueryBuilder('w')
            ->delete()
            ->where('w.id = :id')
            ->setParameter('id', $wsdlId)
            ->getQuery()
            ->execute();
    }
    /**
     * Find package by id and user id
     * @param int $id
     * @param User $user
     * @param string $throwNotFoundException
     * @throws NotFoundHttpException
     * @return Wsdl
     */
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
