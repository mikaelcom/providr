<?php
namespace AppBundle\Repository;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\User;

class WsdlVersionRepository extends EntityRepository
{
    /**
     * @param string $versionId
     * @return mixed|\Doctrine\DBAL\Driver\Statement|NULL
     */
    public function deleteById($versionId)
    {
        return $this->createQueryBuilder('v')
            ->delete()
            ->where('v.id = :id')
            ->setParameter('id', $versionId)
            ->getQuery()
            ->execute();
    }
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
            ->setParameter('user', $user)
            ->setParameter('wsdlId', $wsdlId)
            ->setParameter('id', $versionId)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$version && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }
        return $version;
    }
}
