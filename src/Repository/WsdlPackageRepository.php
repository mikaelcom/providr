<?php

namespace App\Repository;

use DateTime;
use Doctrine\DBAL\Driver\Statement;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Entity\WsdlPackage;
use App\Entity\WsdlVersion;
use App\Entity\User;
use App\Entity\Wsdl;

class WsdlPackageRepository extends EntityRepository
{
    /**
     * Find latest packages.
     *
     * @param WsdlVersion $version
     * @param bool        $throwNotFoundException
     *
     * @return WsdlPackage[]
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function findLatestOneByVersion(WsdlVersion $version, $throwNotFoundException = true)
    {
        $package = $this->createQueryBuilder('p')
            ->where('p.wsdlVersion = :version')
            ->andWhere(sprintf('p.%s != :delete', WsdlPackage::$deleteFieldName))
            ->setParameter('version', $version)
            ->setParameter(WsdlPackage::$deleteFieldName, WsdlPackage::$toBeDeleted)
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
     * @param int  $wsdlId
     * @param int  $versionId
     * @param int  $packageId
     * @param User $user
     * @param bool $throwNotFoundException
     *
     * @return WsdlPackage
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function findOneByIdsAndUser($wsdlId, $versionId, $packageId, User $user, $throwNotFoundException = true)
    {
        $package = $this->createQueryBuilder('p')
            ->join('p.wsdlVersion', 'v')
            ->join('v.wsdl', 'w')
            ->select('p,v,w')
            ->where('w.user = :user')
            ->andwhere('w.id = :wsdlId')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere('v.id = :versionId')
            ->andWhere(sprintf('v.%s != :delete', WsdlVersion::$deleteFieldName))
            ->andWhere('p.id = :id')
            ->andWhere(sprintf('p.%s != :delete', WsdlPackage::$deleteFieldName))
            ->setParameter('user', $user)
            ->setParameter('wsdlId', $wsdlId)
            ->setParameter('versionId', $versionId)
            ->setParameter('id', $packageId)
            ->setParameter('delete', WsdlPackage::$toBeDeleted)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$package && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }

        return $package;
    }

    /**
     * @param int  $wsdlId
     * @param int  $versionId
     * @param int  $packageId
     * @param bool $throwNotFoundException
     *
     * @return WsdlPackage
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function findOnePublicByIds($wsdlId, $versionId, $packageId, $throwNotFoundException = true)
    {
        $package = $this->createQueryBuilder('p')
            ->join('p.wsdlVersion', 'v')
            ->join('v.wsdl', 'w')
            ->select('p,v,w')
            ->where('w.mode = :mode')
            ->andwhere('w.id = :wsdlId')
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere('v.id = :versionId')
            ->andWhere(sprintf('v.%s != :delete', WsdlVersion::$deleteFieldName))
            ->andWhere('p.id = :id')
            ->andWhere(sprintf('p.%s != :delete', WsdlPackage::$deleteFieldName))
            ->setParameter('wsdlId', $wsdlId)
            ->setParameter('versionId', $versionId)
            ->setParameter('id', $packageId)
            ->setParameter('delete', WsdlPackage::$toBeDeleted)
            ->setParameter('mode', Wsdl::MODE_PUBLIC)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
        if (!$package && $throwNotFoundException) {
            throw new NotFoundHttpException();
        }

        return $package;
    }

    /**
     * @return WsdlPackage[]
     */
    public function findPackagesToDelete()
    {
        return $this->findEntitiesToDelete();
    }

    /**
     * Find waiting packages.
     *
     * @return WsdlPackage[]
     */
    public function findWaitingPackages()
    {
        return $this->createQueryBuilder('p')
            ->join('p.wsdlVersion', 'v')
            ->join('v.wsdl', 'w')
            ->where('p.state = :state')
            ->andWhere(sprintf('p.%s != :delete', WsdlPackage::$deleteFieldName))
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere(sprintf('v.%s != :delete', WsdlVersion::$deleteFieldName))
            ->setParameter('state', WsdlPackage::STATE_WAITING)
            ->setParameter('delete', WsdlPackage::$toBeDeleted)
            ->orderBy('p.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find waiting packages.
     *
     * @return WsdlPackage[]
     */
    public function findPackagesWithoutDoc()
    {
        return $this->createQueryBuilder('p')
            ->join('p.wsdlVersion', 'v')
            ->join('v.wsdl', 'w')
            ->where('p.docGenerationStartedAt IS NULL')
            ->andWhere('p.state = :state')
            ->andWhere(sprintf('p.%s != :delete', WsdlPackage::$deleteFieldName))
            ->andWhere(sprintf('w.%s != :delete', Wsdl::$deleteFieldName))
            ->andWhere(sprintf('v.%s != :delete', WsdlVersion::$deleteFieldName))
            ->setParameter('delete', WsdlPackage::$toBeDeleted)
            ->setParameter('state', WsdlPackage::STATE_GENERATED)
            ->orderBy('p.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Mark as being generated.
     *
     * @param WsdlPackage[] $packages
     *
     * @return mixed|Statement|null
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
     * @param WsdlPackage $package
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    protected function updatePackage(WsdlPackage $package)
    {
        $this->getEntityManager()->persist($package);

        return $this->getEntityManager()->flush($package);
    }

    /**
     * Update generation started at.
     *
     * @param WsdlPackage $package
     * @param DateTime    $startedAt
     *
     * @return mixed|Statement|null
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function updatePackageGenerationStartedAt(WsdlPackage $package, DateTime $startedAt)
    {
        return $this->updatePackage($package->setGenerationStartedAt($startedAt));
    }

    /**
     * Update generation started at.
     *
     * @param WsdlPackage $package
     * @param DateTime    $startedAt
     *
     * @return mixed|Statement|null
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function updatePackageDocGenerationStartedAt(WsdlPackage $package, DateTime $startedAt)
    {
        return $this->updatePackage($package->setDocGenerationStartedAt($startedAt));
    }

    /**
     * Update generation ended at.
     *
     * @param WsdlPackage $package
     * @param $filesCount
     * @param $linesCount
     * @param $foldersCount
     * @param $size
     * @param DateTime $endedAt
     * @param float    $duration
     *
     * @return mixed|Statement|null
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function updatePackageGenerationEndedAt(WsdlPackage $package, $filesCount, $linesCount, $foldersCount, $size, DateTime $endedAt, $duration)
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
     * Update doc generation ended at.
     *
     * @param WsdlPackage $package
     * @param DateTime    $endedAt
     * @param float       $duration
     *
     * @return mixed|Statement|null
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function updatePackageDocGenerationEndedAt(WsdlPackage $package, DateTime $endedAt, $duration)
    {
        return $this->updatePackage($package->setDocGenerationEndedAt($endedAt)->setDocGenerationDuration($duration));
    }

    /**
     * @param WsdlPackage $package
     * @param DateTime    $failedAt
     * @param string      $trace
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function updatePackageGenerationFailed(WsdlPackage $package, DateTime $failedAt, $trace)
    {
        return $this->updatePackage($package->setGenerationEndedAt($failedAt)->setTrace($trace)->setState(WsdlPackage::STATE_ON_ERROR));
    }

    /**
     * @param WsdlPackage $package
     * @param int         $count
     *
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function updatePackageDownloadCount(WsdlPackage $package, $count = 1)
    {
        return $this->updatePackage($package->setDownloadCount($package->getDownloadCount() + $count));
    }
}
