<?php
namespace AppBundle\Repository;

use Doctrine\ORM\EntityRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Entity\WsdlVersion;

class WsdlPackageRepository extends EntityRepository
{
    const MYSQL_FORMAT = 'Y-m-d H:i:s';
    public function updatePackage(WsdlPackage $package)
    {
        $this->getEntityManager()->persist($package);
        return $this->getEntityManager()->flush($package);
    }
    /**
     * Find latest packages
     * @return WsdlPackage[]
     */
    public function findLatestOneByVersion(WsdlVersion $version, $throwNotFoundException = true)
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
    /**
     * Find waiting packages
     * @return WsdlPackage[]
     */
    public function findWaitingPackages()
    {
        return $this->createQueryBuilder('p')
            ->where('p.state = :state')
            ->setParameter('state', WsdlPackage::STATE_WAITING)
            ->orderBy('p.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
    /**
     * Mark as begin processed
     * @param WsdlPackage[] $packages
     * @return mixed|\Doctrine\DBAL\Driver\Statement|NULL
     */
    public function markPackagesAsBeingGenerated($packages)
    {
        return $this->createQueryBuilder('p')
            ->update()
            ->set('p.state', WsdlPackage::STATE_GENERATING)
            ->where('p.id IN (:id)')
            ->setParameter('id', array_map(function (WsdlPackage $package) {
            return $package->getId();
        }, $packages))
            ->getQuery()
            ->execute();
    }
    /**
     * Update generation started at
     * @param WsdlPackage $package
     * @param \DateTime $startedAt
     * @return mixed|\Doctrine\DBAL\Driver\Statement|NULL
     */
    public function updatePackageGenerationStartedAt(WsdlPackage $package, \DateTime $startedAt)
    {
        return $this->updatePackage($package->setGenerationStartedAt($startedAt));
    }
    /**
     * Update generation started at
     * @param WsdlPackage $package
     * @param \DateTime $endedAt
     * @param float $duration
     * @return mixed|\Doctrine\DBAL\Driver\Statement|NULL
     */
    public function updatePackageGenerationEndedAt(WsdlPackage $package, $filesCount, $linesCount, $foldersCount, $size, \DateTime $endedAt, $duration)
    {
        return $this->updatePackage($package->setGenerationEndedAt($endedAt)
            ->setGenerationDuration($duration)
            ->setGeneratedFiles($filesCount)
            ->setGeneratedLines($linesCount)
            ->setGeneratedFolders($foldersCount)
            ->setGeneratedSize($size)
            ->setState(WsdlPackage::STATE_GENERATED));
    }
    /**
     * @param WsdlPackage $package
     * @param \DateTime $failedAt
     * @param string $trace
     */
    public function updatePackageGenerationFailed(WsdlPackage $package, \DateTime $failedAt, $trace)
    {
        return $this->updatePackage($package->setGenerationEndedAt($failedAt)
            ->setTrace($trace)
            ->setState(WsdlPackage::STATE_ON_ERROR));
    }
}
