<?php

namespace App\Repository;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Entity\User;
use App\Entity\Wsdl;
use App\Entity\ExploreSearchForm;

class WsdlRepository extends EntityRepository
{
    /**
     * Find package by id and user id.
     *
     * @param int  $id
     * @param User $user
     * @param bool $throwNotFoundException
     *
     * @return Wsdl
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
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
     * @return Wsdl[]
     */
    public function findWsdlsToUpdate()
    {
        return $this->createQueryBuilder('w')
            ->select('w')
            ->where('w.updateDetection = :updateDetection')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->setParameter('updateDetection', true)
            ->setParameter('delete', Wsdl::$toBeDeleted)
            ->getQuery()
            ->getResult();
    }

    public function getPublicProjectsQuery(ExploreSearchForm $searchForm = null)
    {
        $queryBuilder = $this->createQueryBuilder('w')
            ->where('w.mode = :mode')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->setParameter('delete', Wsdl::$toBeDeleted)
            ->setParameter('mode', Wsdl::MODE_PUBLIC)
            ->orderBy('w.createdAt', 'DESC');
        if ($searchForm instanceof ExploreSearchForm) {
            if (!empty($searchForm->name)) {
                $queryBuilder->andWhere('w.name LIKE :name')->setParameter('name', sprintf('%%%s%%', $searchForm->name));
            }
        }

        return $queryBuilder;
    }

    /**
     * @param int $id
     *
     * @return Wsdl
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function findOnePublicProjectById($id)
    {
        $project = $this->createQueryBuilder('w')
            ->select('w')
            ->where('w.mode = :mode')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere('w.id = :id')
            ->setParameter('delete', Wsdl::$toBeDeleted)
            ->setParameter('mode', Wsdl::MODE_PUBLIC)
            ->setParameter('id', $id)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$project) {
            throw new NotFoundHttpException();
        }

        return $project;
    }

    /**
     * @return Wsdl[]
     */
    public function findPublicProjects()
    {
        return $this->createQueryBuilder('w')
            ->select('w')
            ->where('w.mode = :mode')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->setParameter('delete', Wsdl::$toBeDeleted)
            ->setParameter('mode', Wsdl::MODE_PUBLIC)
            ->getQuery()
            ->getResult();
    }

    /**
     * @param User $user
     *
     * @return Wsdl[]
     */
    public function findPublicProjectsByUser(User $user)
    {
        return $this->createQueryBuilder('w')
            ->select('w')
            ->where('w.mode = :mode')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere('w.user = :user')
            ->setParameter('delete', Wsdl::$toBeDeleted)
            ->setParameter('mode', Wsdl::MODE_PUBLIC)
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();
    }
}
