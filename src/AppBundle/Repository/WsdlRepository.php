<?php
namespace AppBundle\Repository;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use AppBundle\Entity\User;
use AppBundle\Entity\Wsdl;

class WsdlRepository extends EntityRepository
{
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
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->setParameter('id', $id)
            ->setParameter('user', $user)
            ->setParameter('delete', Wsdl::$toBeDeleted)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$wsdl && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }
        return $wsdl;
    }
    /**
     * @return Wsdl[]
     */
    public function findWsdlsToDelete()
    {
        return $this->findEntitiesToDelete();
    }
}
