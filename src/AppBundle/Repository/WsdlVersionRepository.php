<?php

namespace AppBundle\Repository;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\User;

class WsdlVersionRepository extends EntityRepository
{
    /**
     * @param Wsdl $wsdl
     * @param string $throwNotFoundException
     * @throws NotFoundHttpException
     * @return WsdlVersion
     */
    public function findLatestOneByWsdl(Wsdl $wsdl, $throwNotFoundException = true)
    {
        $version = $this->createQueryBuilder('v')
            ->where('v.wsdl = :wsdl')
            ->andWhere(sprintf('v.%s != :delete', WsdlVersion::$deleteFieldName))
            ->setParameter('wsdl', $wsdl)
            ->setParameter('delete', WsdlVersion::$toBeDeleted)
            ->setMaxResults(1)
            ->orderBy('v.createdAt', 'DESC')
            ->getQuery()
            ->getOneOrNullResult();
        if (!$version && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }
        return $version;
    }
    /**
     * @param int $wsdlId
     * @param int $versionId
     * @param int $userId
     * @param string $throwNotFoundException
     * @throws NotFoundHttpException
     * @return WsdlVersion
     */
    public function findOneByIdsAndUser($wsdlId, $versionId, User $user, $throwNotFoundException = true)
    {
        $version = $this->createQueryBuilder('v')
            ->join('v.wsdl', 'w')
            ->select('v,w')
            ->where('w.user = :user')
            ->andwhere('w.id = :wsdlId')
            ->andWhere('v.id = :id')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere(sprintf('v.%s != :delete', WsdlVersion::$deleteFieldName))
            ->setParameter('user', $user)
            ->setParameter('wsdlId', $wsdlId)
            ->setParameter('id', $versionId)
            ->setParameter('delete', WsdlVersion::$toBeDeleted)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$version && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }
        return $version;
    }
    /**
     * @param int $wsdlId
     * @param int $versionId
     * @param string $throwNotFoundException
     * @throws NotFoundHttpException
     * @return WsdlVersion
     */
    public function findOnePublicByIds($wsdlId, $versionId, $throwNotFoundException = true)
    {
        $version = $this->createQueryBuilder('v')
            ->join('v.wsdl', 'w')
            ->select('v,w')
            ->where('w.mode = :mode')
            ->andwhere('w.id = :wsdlId')
            ->andWhere('v.id = :id')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere(sprintf('v.%s != :delete', WsdlVersion::$deleteFieldName))
            ->setParameter('wsdlId', $wsdlId)
            ->setParameter('id', $versionId)
            ->setParameter('delete', WsdlVersion::$toBeDeleted)
            ->setParameter('mode', Wsdl::MODE_PUBLIC)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$version && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }
        return $version;
    }
    /**
     * @return WsdlVersion[]
     */
    public function findVersionsToDelete()
    {
        return $this->findEntitiesToDelete();
    }
}
