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
    /**
     * @param number $offset
     */
    public function findPublicProjects($offset = 0)
    {
        $queryBuilder = $this->createQueryBuilder('w')
            ->where('w.mode = :mode')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->setParameter('delete', Wsdl::$toBeDeleted)
            ->setParameter('mode', Wsdl::MODE_PUBLIC)
            ->setFirstResult($offset);
        return $queryBuilder->getQuery()->getResult();
    }
    /**
     * @param int $id
     * @param string $name
     * @throws NotFoundHttpException
     * @return mixed|NULL|\Doctrine\DBAL\Driver\Statement
     */
    public function findOnePublicProjectByIdAndName($id, $name)
    {
        $project = $this->createQueryBuilder('w')
            ->where('w.mode = :mode')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere('w.id = :id')
            ->andWhere('w.name = :name')
            ->setParameter('delete', Wsdl::$toBeDeleted)
            ->setParameter('mode', Wsdl::MODE_PUBLIC)
            ->setParameter('id', $id)
            ->setParameter('name', $name)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$project) {
            throw new NotFoundHttpException();
        }
        return $project;
    }
}
